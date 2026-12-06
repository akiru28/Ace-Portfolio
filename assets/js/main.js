document.addEventListener('DOMContentLoaded', () => {
  const menuButton = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.primary-nav');
  if (menuButton && nav) {
    menuButton.addEventListener('click', () => {
      const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
      menuButton.setAttribute('aria-expanded', String(!isOpen));
      menuButton.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
      nav.classList.toggle('nav-open', !isOpen);
      document.body.classList.toggle('menu-open', !isOpen);
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      menuButton.setAttribute('aria-expanded', 'false');
      nav.classList.remove('nav-open');
      document.body.classList.remove('menu-open');
    }));
  }

  // Typewriter text uses only roles already present in the original portfolio.
  const typeTarget = document.getElementById('typewriter');
  if (typeTarget && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const phrases = ['Matulog', 'Magkape', 'Kumain'];
    let phrase = 0, index = phrases[0].length, deleting = false;
    const tick = () => {
      const current = phrases[phrase];
      if (!deleting) {
        index++;
        typeTarget.textContent = current.slice(0, index);
        if (index >= current.length) { deleting = true; setTimeout(tick, 1700); return; }
      } else {
        index--;
        typeTarget.textContent = current.slice(0, index);
        if (index <= 0) { deleting = false; phrase = (phrase + 1) % phrases.length; }
      }
      setTimeout(tick, deleting ? 28 : 48);
    };
    setTimeout(tick, 1800);
  }

  // Scroll reveal: GSAP/ScrollTrigger when available, IntersectionObserver fallback otherwise.
  const revealItems = document.querySelectorAll('.reveal');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reducedMotion) {
    revealItems.forEach(el => el.classList.add('is-visible'));
  } else if (window.gsap && window.ScrollTrigger) {
    gsap.registerPlugin(ScrollTrigger);
    revealItems.forEach(el => {
      gsap.fromTo(el, { y: 28, opacity: 0 }, {
        y: 0, opacity: 1, duration: .75, ease: 'power2.out',
        scrollTrigger: { trigger: el, start: 'top 90%', once: true }
      });
    });
  } else if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: .12 });
    revealItems.forEach(el => observer.observe(el));
  } else {
    revealItems.forEach(el => el.classList.add('is-visible'));
  }

  const form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', event => {
      event.preventDefault();
      const status = document.getElementById('form-status');
      if (!form.reportValidity()) return;
      const data = new FormData(form);
      const name = String(data.get('name')).trim();
      const email = String(data.get('email')).trim();
      const message = String(data.get('message')).trim();
      if (name.length < 2 || message.length < 10) {
        status.textContent = 'Please check your name and message.';
        return;
      }
      const subject = encodeURIComponent(`Portfolio inquiry from ${name}`);
      const body = encodeURIComponent(`Name: ${name}\nEmail: ${email}\n\n${message}`);
      status.textContent = 'Opening your email application…';
      const recipient = form.dataset.recipient || '';
      window.location.href = `mailto:${encodeURIComponent(recipient)}?subject=${subject}&body=${body}`;
    });
  }

  // Update active section in the single-page navigation.
  const sections = document.querySelectorAll('main section[id]');
  const navLinks = document.querySelectorAll('.primary-nav a[href*="#"]');
  if ('IntersectionObserver' in window && sections.length && navLinks.length) {
    const sectionObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          navLinks.forEach(link => {
            const active = link.getAttribute('href').endsWith(`#${entry.target.id}`);
            if (active) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
          });
        }
      });
    }, { rootMargin: '-35% 0px -55% 0px' });
    sections.forEach(section => sectionObserver.observe(section));
  }
});
