import { Editor } from '@tiptap/core';
import BubbleMenu from '@tiptap/extension-bubble-menu';
import Image from '@tiptap/extension-image';
import StarterKit from '@tiptap/starter-kit';

window.postTiptapEditor = function ({ uploadUrl }) {
	let editor = null;

	return {
		uploadUrl,
		isUploadingImage: false,
		uiVersion: 0,

		syncContentFromEditor(tiptapEditor) {
			this.content = tiptapEditor.getHTML();
		},

		normalizedContent() {
			if (!this.content || this.content.trim() === '') {
				return '<p></p>';
			}

			return this.content;
		},

		init() {
			if (editor) {
				editor.destroy();
			}

			const extensions = [StarterKit, Image];

			if (this.$refs?.bubbleMenu) {
				extensions.push(
					BubbleMenu.configure({
						element: this.$refs.bubbleMenu,
						shouldShow: ({ editor: tiptapEditor, from, to }) => tiptapEditor.isEditable && from !== to,
						tippyOptions: {
							placement: 'top',
							offset: [0, 10],
							duration: 120,
						},
					}),
				);
			}

			editor = new Editor({
				element: this.$refs.editor,
				extensions,
				content: this.normalizedContent(),
				editorProps: {
					attributes: {
						class: 'tiptap-content prose prose-blue max-w-none min-h-[320px] px-4 py-4 text-gray-800 focus:outline-none',
					},
				},
				onCreate: ({ editor: tiptapEditor }) => {
					this.syncContentFromEditor(tiptapEditor);
					this.uiVersion += 1;
				},
				onUpdate: ({ editor: tiptapEditor }) => {
					this.syncContentFromEditor(tiptapEditor);
					this.uiVersion += 1;
				},
				onSelectionUpdate: () => {
					this.uiVersion += 1;
				},
			});

			this.$watch('content', (value) => {
				if (!editor) {
					return;
				}

				const nextValue = !value || value.trim() === '' ? '<p></p>' : value;

				if (nextValue === editor.getHTML()) {
					return;
				}

				editor.commands.setContent(nextValue, false);
				this.uiVersion += 1;
			});
		},

		destroy() {
			if (!editor) {
				return;
			}

			editor.destroy();
			editor = null;
		},

		run(command) {
			if (!editor) {
				return;
			}

			command(editor.chain().focus()).run();
			this.syncContentFromEditor(editor);
			this.uiVersion += 1;
		},

		async uploadAndInsertImage(event) {
			const file = event?.target?.files?.[0];

			if (!file || !editor || this.isUploadingImage) {
				return;
			}

			const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
			const formData = new FormData();
			formData.append('image', file);

			this.isUploadingImage = true;

			try {
				const response = await fetch(this.uploadUrl, {
					method: 'POST',
					headers: {
						Accept: 'application/json',
						'X-CSRF-TOKEN': csrfToken ?? '',
					},
					body: formData,
				});

				if (!response.ok) {
					throw new Error('No se pudo subir la imagen.');
				}

				const payload = await response.json();

				if (!payload?.url) {
					throw new Error('La respuesta del servidor no incluyo una URL valida.');
				}

				editor.chain().focus().setImage({ src: payload.url }).run();
				this.syncContentFromEditor(editor);
				this.uiVersion += 1;
			} catch (error) {
				console.error(error);
				window.alert('No fue posible insertar la imagen. Intenta de nuevo.');
			} finally {
				this.isUploadingImage = false;
				event.target.value = '';
			}
		},

		isActive(name, options = {}) {
			// Depend on a reactive value so Alpine re-evaluates active styles even when HTML doesn't change.
			const _uiVersion = this.uiVersion;
			void _uiVersion;

			if (!editor) {
				return false;
			}

			return editor.isActive(name, options);
		},

		setParagraph() {
			this.run((chain) => chain.setParagraph());
		},

		toggleHeading(level) {
			this.run((chain) => chain.toggleHeading({ level }));
		},

		toggleBold() {
			this.run((chain) => chain.toggleBold());
		},

		toggleItalic() {
			this.run((chain) => chain.toggleItalic());
		},

		openImagePicker() {
			this.$refs.imageInput.click();
		},
	};
};

function initPublicUi() {
	if (!document.querySelector('[data-ptm-public]')) {
		return;
	}

	const header = document.querySelector('[data-ptm-header]');
	const navToggle = document.querySelector('[data-ptm-nav-toggle]');
	const mobileMenu = document.querySelector('[data-ptm-mobile-menu]');
	const openIcon = document.querySelector('[data-ptm-nav-icon-open]');
	const closeIcon = document.querySelector('[data-ptm-nav-icon-close]');
	const modal = document.querySelector('[data-ptm-gallery-modal]');
	const modalImage = document.querySelector('[data-ptm-gallery-image]');
	let closeMenuFn = null;
	let closeModalFn = null;
	let closeDropdownsFn = null;

	const updateScrollLock = () => {
		const menuOpen = mobileMenu ? !mobileMenu.hidden : false;
		const modalOpen = modal ? !modal.hidden : false;
		document.body.classList.toggle('overflow-hidden', menuOpen || modalOpen);
	};

	if (header) {
		const syncHeaderState = () => {
			header.classList.toggle('bg-stone-50', window.scrollY <= 8);
			header.classList.toggle('shadow-sm', window.scrollY > 8);
			header.classList.toggle('border-stone-300/80', window.scrollY > 8);
		};

		syncHeaderState();

		if (header.dataset.ptmScrollBound !== 'true') {
			window.addEventListener('scroll', syncHeaderState, { passive: true });
			header.dataset.ptmScrollBound = 'true';
		}
	}

	if (navToggle && mobileMenu) {
		const closeMenu = () => {
			navToggle.setAttribute('aria-expanded', 'false');
			mobileMenu.hidden = true;
			if (openIcon) {
				openIcon.classList.remove('hidden');
			}
			if (closeIcon) {
				closeIcon.classList.add('hidden');
			}
			if (closeDropdownsFn) {
				closeDropdownsFn();
			}
			updateScrollLock();
		};

		const openMenu = () => {
			navToggle.setAttribute('aria-expanded', 'true');
			mobileMenu.hidden = false;
			if (openIcon) {
				openIcon.classList.add('hidden');
			}
			if (closeIcon) {
				closeIcon.classList.remove('hidden');
			}
			updateScrollLock();
		};

		if (navToggle.dataset.ptmBound !== 'true') {
			navToggle.dataset.ptmBound = 'true';

			navToggle.addEventListener('click', () => {
				const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
				if (isOpen) {
					closeMenu();
					return;
				}
				openMenu();
			});

			mobileMenu.querySelectorAll('a').forEach((link) => {
				link.addEventListener('click', closeMenu);
			});

			window.addEventListener('resize', () => {
				if (window.matchMedia('(min-width: 1024px)').matches) {
					closeMenu();
				}
			});
		}

		closeMenuFn = closeMenu;
	}

	const closeDropdown = (dropdown) => {
		const toggle = dropdown.querySelector('[data-ptm-dropdown-toggle]');
		const menu = dropdown.querySelector('[data-ptm-dropdown-menu]');
		const chevron = dropdown.querySelector('[data-ptm-dropdown-chevron]');

		if (toggle) {
			toggle.setAttribute('aria-expanded', 'false');
		}
		if (menu) {
			menu.hidden = true;
		}
		if (chevron) {
			chevron.classList.remove('rotate-180');
		}
	};

	const openDropdown = (dropdown) => {
		closeDropdownsFn?.();
		const toggle = dropdown.querySelector('[data-ptm-dropdown-toggle]');
		const menu = dropdown.querySelector('[data-ptm-dropdown-menu]');
		const chevron = dropdown.querySelector('[data-ptm-dropdown-chevron]');

		if (toggle) {
			toggle.setAttribute('aria-expanded', 'true');
		}
		if (menu) {
			menu.hidden = false;
		}
		if (chevron) {
			chevron.classList.add('rotate-180');
		}
	};

	document.querySelectorAll('[data-ptm-dropdown]').forEach((dropdown) => {
		if (dropdown.dataset.ptmDropdownBound === 'true') {
			return;
		}
		dropdown.dataset.ptmDropdownBound = 'true';

		const toggle = dropdown.querySelector('[data-ptm-dropdown-toggle]');

		if (toggle) {
			toggle.addEventListener('click', (event) => {
				event.stopPropagation();
				const isOpen = toggle.getAttribute('aria-expanded') === 'true';
				if (isOpen) {
					closeDropdown(dropdown);
				} else {
					openDropdown(dropdown);
				}
			});
		}
	});

	closeDropdownsFn = () => {
		document.querySelectorAll('[data-ptm-dropdown]').forEach(closeDropdown);
	};

	if (modal && modalImage) {
		const closeModal = () => {
			modal.hidden = true;
			modal.classList.add('hidden');
			modalImage.src = '';
			modalImage.alt = '';
			updateScrollLock();
		};

		document.querySelectorAll('[data-ptm-gallery-open]').forEach((trigger) => {
			trigger.addEventListener('click', () => {
				const imageSrc = trigger.getAttribute('data-image-src') ?? '';
				const imageAlt = trigger.getAttribute('data-image-alt') ?? '';

				if (!imageSrc) {
					return;
				}

				modalImage.src = imageSrc;
				modalImage.alt = imageAlt;
				modal.hidden = false;
				modal.classList.remove('hidden');
				updateScrollLock();
			});
		});

		document.querySelectorAll('[data-ptm-gallery-close]').forEach((closeTrigger) => {
			closeTrigger.addEventListener('click', closeModal);
		});

		modal.addEventListener('click', (event) => {
			if (event.target === modal) {
				closeModal();
			}
		});

		closeModalFn = closeModal;
	}

	document.addEventListener('click', (event) => {
		if (closeDropdownsFn && !event.target.closest('[data-ptm-dropdown]')) {
			closeDropdownsFn();
		}
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') {
			return;
		}

		if (closeDropdownsFn) {
			closeDropdownsFn();
		}

		if (mobileMenu && navToggle && navToggle.getAttribute('aria-expanded') === 'true' && closeMenuFn) {
			closeMenuFn();
		}

		if (modal && !modal.hidden && closeModalFn) {
			closeModalFn();
		}
	});
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', initPublicUi, { once: true });
} else {
	initPublicUi();
}

// Re-bind handlers after Livewire client-side navigation updates the DOM.
document.addEventListener('livewire:navigated', initPublicUi);
