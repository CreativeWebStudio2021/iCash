(function () {
  var form = document.getElementById('aggiornamento-form');
  if (!form) return;

  var source = form.querySelector('#testo');
  var area = form.querySelector('[data-rich-area]');
  var toolbar = form.querySelector('.rich-toolbar');
  if (!source || !area) return;

  function escapeHtml(text) {
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function plainToHtml(text) {
    text = String(text || '').replace(/\r\n/g, '\n').trim();
    if (!text) return '<p><br></p>';
    if (/<(p|h2|ul|ol|li|strong|em|b|i|a|br|div)\b/i.test(text)) return cleanHtml(text);
    return text.split(/\n{2,}/).map(function (para) {
      para = para.trim();
      if (!para) return '';
      return '<p>' + escapeHtml(para).replace(/\n/g, '<br>') + '</p>';
    }).filter(Boolean).join('') || '<p><br></p>';
  }

  function cleanHtml(html) {
    html = String(html || '');
    html = html.replace(/<!--[\s\S]*?-->/g, '');
    html = html.replace(/<\/?(div|h1|h3|h4|h5|h6|blockquote)\b[^>]*>/gi, '[[B]]');
    html = html.replace(/<(p|h2|ul|ol|li|strong|em|b|i)\b[^>]*>/gi, function (_m, tag) {
      return '<' + tag.toLowerCase() + '>';
    });
    html = html.replace(/<br\b[^>]*>/gi, '<br>');
    html = html.replace(/<a\b[^>]*href\s*=\s*(?:"([^"]*)"|'([^']*)')[^>]*>/gi, function (_m, href1, href2) {
      var href = String(href1 || href2 || '').trim();
      if (!href || /^\s*javascript:/i.test(href) || /^\s*data:/i.test(href)) return '<a>';
      if (!/^(https?:\/\/|\/|#|mailto:)/i.test(href)) return '<a>';
      return '<a href="' + escapeHtml(href) + '">';
    });
    html = html.replace(/<a\b(?![^>]*href)[^>]*>/gi, '<a>');
    html = html.replace(/<(?!\/?(?:p|h2|ul|ol|li|strong|em|b|i|a|br)\b)[^>]+>/gi, '');
    html = html.replace(/(?:\[\[B\]\]\s*){2,}/g, '[[B]]');
    html = html.replace(/\[\[B\]\]/g, '<br>');
    html = html.replace(/<\/(p|h2|ul|ol)>\s*<br>/gi, '</$1>');
    html = html.replace(/(?:<br>\s*)+(<(?:p|h2|ul|ol)\b)/gi, '$1');
    html = html.replace(/^(?:\s*<br>)+|(?:<br>\s*)+$/gi, '');
    return html.trim();
  }

  function sync() {
    var html = cleanHtml(area.innerHTML);
    if (html === '<br>' || html === '<p><br></p>' || html === '<p></p>') html = '';
    source.value = html;
  }

  area.innerHTML = plainToHtml(source.value);
  try {
    document.execCommand('defaultParagraphSeparator', false, 'p');
  } catch (err) {}
  area.addEventListener('focus', function () {
    try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (err) {}
  });
  area.addEventListener('paste', function (ev) {
    var data = ev.clipboardData;
    if (!data) return;
    ev.preventDefault();
    var html = data.getData('text/html');
    var text = data.getData('text/plain');
    var clean = html ? cleanHtml(html) : plainToHtml(text);
    if (!clean) return;
    area.focus();
    document.execCommand('insertHTML', false, clean);
    sync();
  });
  area.addEventListener('input', sync);
  area.addEventListener('blur', sync);

  if (toolbar) {
    toolbar.addEventListener('click', function (ev) {
      var btn = ev.target.closest('[data-rich-cmd]');
      if (!btn) return;
      ev.preventDefault();
      area.focus();
      var cmd = btn.getAttribute('data-rich-cmd');
      if (cmd === 'createLink') {
        var url = window.prompt('Indirizzo del link (https://… o /percorso)', 'https://');
        if (!url) return;
        document.execCommand('createLink', false, url);
      } else {
        document.execCommand(cmd, false, null);
      }
      sync();
    });
  }

  form.addEventListener('submit', function (ev) {
    sync();
    if (!source.value.replace(/<[^>]+>/g, '').trim()) {
      ev.preventDefault();
      alert('Inserisci il testo dell’aggiornamento.');
      area.focus();
    }
  });
})();
