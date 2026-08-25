document.addEventListener('DOMContentLoaded', () => {
	const toggle = document.querySelector('.menu-toggle');
	const navigation = document.querySelector('.primary-navigation');
	const header = document.querySelector('.site-header');

	if (toggle && navigation) {
		toggle.addEventListener('click', () => {
			const isOpen = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', String(!isOpen));
			navigation.classList.toggle('is-open');
			document.body.classList.toggle('menu-is-open');
		});

		navigation.querySelectorAll('a').forEach((link) => {
			link.addEventListener('click', () => {
				toggle.setAttribute('aria-expanded', 'false');
				navigation.classList.remove('is-open');
				document.body.classList.remove('menu-is-open');
			});
		});
	}

	const setHeaderState = () => {
		if (header) {
			header.classList.toggle('is-scrolled', window.scrollY > 24);
		}
	};

	setHeaderState();
	window.addEventListener('scroll', setHeaderState, { passive: true });

	document.querySelectorAll('a[href^="#"]').forEach((link) => {
		link.addEventListener('click', (event) => {
			const target = document.querySelector(link.getAttribute('href'));
			if (target) {
				event.preventDefault();
				target.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	});

	const hassleExperience = document.querySelector('[data-hassle-experience]');
	if (hassleExperience) {
		const tabs = Array.from(hassleExperience.querySelectorAll('.hassle-tab'));
		const display = hassleExperience.querySelector('.hassle-display');
		const number = hassleExperience.querySelector('[data-hassle-number]');
		const title = hassleExperience.querySelector('[data-hassle-title]');
		const description = hassleExperience.querySelector('[data-hassle-description]');
		const image = hassleExperience.querySelector('[data-hassle-image]');
		let activeIndex = 0;
		let intervalId;

		const activate = (index) => {
			activeIndex = index;
			const tab = tabs[index];
			tabs.forEach((item, itemIndex) => {
				item.classList.toggle('is-active', itemIndex === index);
				item.setAttribute('aria-selected', String(itemIndex === index));
			});
			display.classList.add('is-changing');
			window.setTimeout(() => {
				number.textContent = String(index + 1).padStart(2, '0');
				title.textContent = tab.dataset.title;
				description.textContent = tab.dataset.description;
				image.src = tab.dataset.image;
				image.alt = tab.dataset.title;
				display.classList.remove('is-changing');
			}, 160);
		};

		const startRotation = () => {
			window.clearInterval(intervalId);
			intervalId = window.setInterval(() => activate((activeIndex + 1) % tabs.length), 4200);
		};

		tabs.forEach((tab, index) => {
			const preload = new Image();
			preload.src = tab.dataset.image;
			['mouseenter', 'focus', 'click'].forEach((eventName) => {
				tab.addEventListener(eventName, () => {
					activate(index);
					startRotation();
				});
			});
		});

		hassleExperience.addEventListener('mouseenter', () => window.clearInterval(intervalId));
		hassleExperience.addEventListener('mouseleave', startRotation);
		if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			startRotation();
		}
	}

	document.querySelectorAll('[data-accordion]').forEach((accordion) => {
		const buttons = Array.from(accordion.querySelectorAll('.faq-item > h3 > button'));
		buttons.forEach((button) => {
			button.addEventListener('click', () => {
				const item = button.closest('.faq-item');
				const panel = document.getElementById(button.getAttribute('aria-controls'));
				const opening = button.getAttribute('aria-expanded') !== 'true';

				buttons.forEach((otherButton) => {
					const otherItem = otherButton.closest('.faq-item');
					const otherPanel = document.getElementById(otherButton.getAttribute('aria-controls'));
					otherButton.setAttribute('aria-expanded', 'false');
					otherItem.classList.remove('is-open');
					otherPanel.hidden = true;
				});

				if (opening) {
					button.setAttribute('aria-expanded', 'true');
					item.classList.add('is-open');
					panel.hidden = false;
				}
			});
		});
	});
});
