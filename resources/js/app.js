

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
			// El encabezado público mantiene el contraste; solo cambia su sombra al desplazar.
			header.classList.toggle('shadow-sm', window.scrollY > 8);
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
				if (window.matchMedia('(min-width: 1091px)').matches) {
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
		let galleryTrigger = null;
		const closeModal = () => {
			modal.hidden = true;
			modal.classList.add('hidden');
			modalImage.src = '';
			modalImage.alt = '';
			updateScrollLock();
			galleryTrigger?.focus();
			galleryTrigger = null;
		};

		document.querySelectorAll('[data-ptm-gallery-open]').forEach((trigger) => {
			trigger.addEventListener('click', () => {
				const imageSrc = trigger.getAttribute('data-image-src') ?? '';
				const imageAlt = trigger.getAttribute('data-image-alt') ?? '';

				if (!imageSrc) {
					return;
				}

				galleryTrigger = trigger;
				modalImage.src = imageSrc;
				modalImage.alt = imageAlt;
				modal.hidden = false;
				modal.classList.remove('hidden');
				updateScrollLock();
				modal.querySelector('[data-ptm-gallery-close]')?.focus();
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
