(() => {
  'use strict';

  const config = window.NEWCAFE_CONFIG || {};

  // 明暗模式切换
  const themeToggle = document.querySelector('.newcafe-theme-toggle');
  const colorSchemeKey = 'newcafe-color-scheme';
  const prefersDark = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
  const applyColorScheme = (dark) => {
    document.body.classList.toggle('newcafe-style-dark', dark);
    document.body.classList.toggle('newcafe-style-light', !dark);
    if (!themeToggle) return;
    const label = dark ? '切换为浅色模式' : '切换为深色模式';
    themeToggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
    themeToggle.setAttribute('aria-label', label);
    themeToggle.title = label;
  };
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const next = !document.body.classList.contains('newcafe-style-dark');
      delete document.body.dataset.colorSchemeAuto;
      try { window.localStorage.setItem(colorSchemeKey, next ? 'dark' : 'light'); } catch (e) {}
      applyColorScheme(next);
    });
  }
  applyColorScheme(document.body.classList.contains('newcafe-style-dark'));
  if (prefersDark && prefersDark.addEventListener) {
    prefersDark.addEventListener('change', (event) => {
      if (document.body.dataset.colorSchemeAuto === '1') applyColorScheme(event.matches);
    });
  }

  // 移动端菜单
  const menuToggle = document.querySelector('.newcafe-menu-toggle');
  const nav = document.querySelector('.newcafe-nav');
  if (menuToggle && nav) {
    menuToggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // 搜索栏
  const searchToggle = document.querySelector('.newcafe-search-toggle');
  const searchBar = document.querySelector('.newcafe-search-bar');
  if (searchToggle && searchBar) {
    searchToggle.addEventListener('click', () => {
      searchBar.hidden = !searchBar.hidden;
      if (!searchBar.hidden) {
        const input = searchBar.querySelector('input[type="search"]');
        if (input) input.focus();
      }
    });
  }

  // 首页轮播
  document.querySelectorAll('.newcafe-carousel').forEach((carousel) => {
    const slides = Array.from(carousel.querySelectorAll('.newcafe-slide'));
    const dots = Array.from(carousel.querySelectorAll('.newcafe-carousel-dot'));
    const prev = carousel.querySelector('.newcafe-carousel-prev');
    const next = carousel.querySelector('.newcafe-carousel-next');
    if (slides.length < 2) return;

    let index = 0;
    let timer = null;

    const show = (nextIndex) => {
      index = (nextIndex + slides.length) % slides.length;
      slides.forEach((slide, i) => slide.classList.toggle('is-active', i === index));
      dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
    };

    if (prev) prev.addEventListener('click', () => show(index - 1));
    if (next) next.addEventListener('click', () => show(index + 1));
    dots.forEach((dot) => {
      dot.addEventListener('click', () => show(Number(dot.dataset.index || 0)));
    });

    if (config.carouselAutoplay) {
      const delay = Math.max(2000, Number(config.carouselDelay) || 5000);
      const start = () => { timer = window.setInterval(() => show(index + 1), delay); };
      const stop = () => { if (timer) window.clearInterval(timer); timer = null; };
      start();
      carousel.addEventListener('mouseenter', stop);
      carousel.addEventListener('mouseleave', start);
      carousel.addEventListener('focusin', stop);
      carousel.addEventListener('focusout', start);
    }
  });

  // 图片灯箱
  const lightbox = document.querySelector('.newcafe-lightbox');
  if (lightbox) {
    const boxImg = lightbox.querySelector('img');
    const closeBtn = lightbox.querySelector('.newcafe-lightbox-close');
    const open = (src, alt) => {
      if (!boxImg) return;
      boxImg.src = src;
      boxImg.alt = alt || '';
      lightbox.hidden = false;
    };
    const close = () => {
      lightbox.hidden = true;
      if (boxImg) boxImg.src = '';
    };

    document.querySelectorAll('.newcafe-article-content img, .newcafe-article-thumb img').forEach((img) => {
      if (!img.getAttribute('src')) return;
      img.addEventListener('click', (event) => {
        event.preventDefault();
        open(img.getAttribute('src'), img.getAttribute('alt'));
      });
    });

    if (closeBtn) closeBtn.addEventListener('click', close);
    lightbox.addEventListener('click', (event) => {
      if (event.target === lightbox) close();
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !lightbox.hidden) close();
    });
  }

  // 代码高亮：为旧文章无语言标记的 <pre> 自动识别语言，再交给 Prism 上色
  const detectCodeLanguage = (text) => {
    const s = text.trim();
    if (!s) return '';
    if (/<\?php|\$wpdb|\$_GET|\$_POST|\$wp_/.test(s)) return 'php';
    // 无 <?php 的 PHP 片段（use / class / $var / :: / ->）
    const phpScore = [
      /\buse\s+[A-Z][\w\\]+;/.test(s),
      /\bnamespace\s+[\w\\]+;/.test(s),
      /\b(class|interface|trait)\s+\w+\s+(extends|implements)\s+\w+/.test(s),
      /\b(public|protected|private)\s+(static\s+)?[\w?\\]+\s+\$[A-Za-z_]/.test(s),
      /\$[A-Za-z_]\w*\s*(=[^=]|->|\[)/.test(s),
      /\b[A-Z][\w\\]*::[A-Za-z_]\w*\(/.test(s),
      /->[A-Za-z_]\w*\(/.test(s),
    ].filter(Boolean).length;
    if (phpScore >= 2) return 'php';
    if (/^\s*<!doctype|<\/?(html|head|body|div|table|form|script|style)\b/i.test(s)) return 'markup';
    if (/\b(SELECT|INSERT|UPDATE|DELETE|CREATE TABLE)\b/i.test(s) && /\b(FROM|INTO|WHERE|VALUES)\b/i.test(s)) return 'sql';
    if (/^\s*(#\s|\$\s|wget\b|curl\b|sudo\b|apt(-get)?\b|yum\b|chmod\b|mkdir\b|cd\s|git\s|bash\b)/m.test(s)) return 'bash';
    if (/^[\s]*[{\[]/.test(s) && /"[A-Za-z0-9_-]+"\s*:/.test(s) && /[}\]]\s*$/.test(s)) return 'json';
    if (/^\s*[.#]?[a-zA-Z][\w-]*\s*\{[\s\S]*?[A-Za-z-]+\s*:[^;]+;/m.test(s) && !/<\?|function\s*\(/.test(s)) return 'css';
    if (/\b(const|let|var|function|=>|document\.|window\.)\b/.test(s)) return 'javascript';
    return '';
  };

  const highlightCode = () => {
    const prism = window.Prism;
    if (!prism || !prism.highlightAll) return;
    document.querySelectorAll('.newcafe-article-content pre').forEach((pre) => {
      let code = pre.querySelector('code');
      if (!code) {
        code = document.createElement('code');
        while (pre.firstChild) code.appendChild(pre.firstChild);
        pre.appendChild(code);
      }
      const explicit = (code.className.match(/language-([\w-]+)/) ||
        pre.className.match(/language-([\w-]+)/) || [])[1];
      const lang = explicit || detectCodeLanguage(code.textContent || '');
      if (lang) {
        code.classList.add('language-' + lang);
        pre.classList.add('language-' + lang);
      }
      // 旧文章的 prettyprint linenums → Prism 行号插件
      if (/\b(prettyprint|linenums)\b/.test(pre.className)) {
        pre.classList.add('line-numbers');
        pre.classList.remove('prettyprint', 'linenums');
      }
    });
    prism.highlightAll();
  };
  highlightCode();

  // 分类目录小工具：把 "(8)" 数量包成徽章
  document.querySelectorAll('.widget_categories .cat-item').forEach((li) => {
    Array.from(li.childNodes).forEach((node) => {
      if (node.nodeType === 3 && /^\s*\(\d+\)\s*$/.test(node.nodeValue || '')) {
        const badge = document.createElement('span');
        badge.className = 'newcafe-cat-count';
        badge.textContent = node.nodeValue.trim();
        node.replaceWith(badge);
      }
    });
  });

  // 返回顶部
  const backTop = document.querySelector('.newcafe-back-top');
  if (backTop) {
    const onScroll = () => { backTop.hidden = window.scrollY < 320; };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  }
})();
