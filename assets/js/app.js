(function () {
  'use strict';
  var csrf = (document.querySelector('meta[name=csrf]') || {}).content;
  document.querySelectorAll('img').forEach(function (image) {
    image.addEventListener('error', function () {
      if (!image.dataset.fallback) {
        image.dataset.fallback = 'true';
        image.src = '../assets/img/dinner-table.jpg';
      }
    });
  });
  var burger = document.getElementById('burger'), nav = document.getElementById('nav');
  if (burger) burger.addEventListener('click', function () { burger.setAttribute('aria-expanded', nav.classList.toggle('open')); });
  if (nav) {
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        nav.classList.remove('open');
        if (burger) burger.setAttribute('aria-expanded', 'false');
      });
    });
  }
  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape' && nav) {
      nav.classList.remove('open');
      if (burger) burger.setAttribute('aria-expanded', 'false');
    }
  });

  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (ev) { if (!confirm(f.dataset.confirm)) ev.preventDefault(); });
  });

  // Form validation (server validates again)
  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    function show(el) {
      var m = el.parentNode.querySelector('.fe');
      if (!m) { m = document.createElement('span'); m.className = 'fe'; el.parentNode.appendChild(m); }
      m.textContent = el.validationMessage; el.classList.add('invalid');
    }
    function clear(el) { var m = el.parentNode.querySelector('.fe'); if (m) m.remove(); el.classList.remove('invalid'); }
    form.addEventListener('submit', function (ev) {
      var pw = form.querySelector('#pw'), pw2 = form.querySelector('#pw2');
      if (pw && pw2) pw2.setCustomValidity(pw.value === pw2.value ? '' : 'Passwords do not match.');
      var bad = false;
      form.querySelectorAll('input,select').forEach(function (el) {
        if (el.type === 'hidden') return;
        if (!el.checkValidity()) { show(el); bad = true; } else clear(el);
      });
      if (bad) { ev.preventDefault(); form.querySelector('.invalid').focus(); }
    });
    form.addEventListener('input', function (ev) { if (ev.target.checkValidity && ev.target.checkValidity()) clear(ev.target); });
  });

  function api(url, opts) {
    return fetch(url, opts).then(function (r) { return r.json().then(function (j) { if (!r.ok) throw new Error(j.error || ('Error ' + r.status)); return j; }); });
  }

  // Debounced live menu search with loading and error states
  var search = document.getElementById('search'), results = document.getElementById('results'), sstatus = document.getElementById('sstatus'), timer;
  function dish(d) {
    var a = document.createElement('article'); a.className = 'card dish';
    var img = document.createElement('img'); img.src = '../assets/img/' + encodeURIComponent(d.image); img.alt = d.name; img.width = 240; img.height = 180;
    var h = document.createElement('h3'); h.textContent = d.name;
    var p = document.createElement('p'); p.textContent = d.description;
    var info = document.createElement('div'); info.className = 'dish-info';
    var meta = document.createElement('div'); meta.className = 'dish-meta';
    var pr = document.createElement('span'); pr.className = 'price'; pr.textContent = Number(d.price).toLocaleString('en-US') + ' RWF';
    var tag = document.createElement('span'); tag.className = 'category-tag'; tag.textContent = d.category;
    meta.append(pr, tag); info.append(h, p, meta); a.append(img, info); return a;   // textContent keeps output XSS-safe
  }
  var categoryButtons = document.querySelectorAll('.category-filter');
  categoryButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      categoryButtons.forEach(function (item) { item.classList.remove('active'); });
      button.classList.add('active');
      if (search) { search.value = button.dataset.category || ''; search.dispatchEvent(new Event('input')); }
    });
  });

  if (search && results) search.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(function () {
      results.classList.add('loading'); sstatus.textContent = 'Searching...';
      api('api.php?action=search&q=' + encodeURIComponent(search.value.trim())).then(function (j) {
        results.replaceChildren();
        if (!j.data.length) { var p = document.createElement('p'); p.className = 'empty'; p.textContent = 'No dishes match your search. Try another name or a category such as Mains.'; results.append(p); }
        j.data.forEach(function (d) { results.append(dish(d)); });
        sstatus.textContent = j.data.length + ' dish(es) found.';
      }).catch(function (e) { sstatus.textContent = 'Search failed: ' + e.message + '. Please try again.'; })
        .finally(function () { results.classList.remove('loading'); });
    }, 300);
  });

  var menuImage = document.getElementById('menu_image'), menuImagePreview = document.getElementById('menu-image-preview');
  if (menuImage && menuImagePreview) {
    menuImage.addEventListener('change', function () {
      menuImagePreview.src = '../assets/img/' + encodeURIComponent(menuImage.value);
    });
  }

  // Day 3: save only non-sensitive booking preferences in localStorage.
  // Customer name and phone number are deliberately excluded.
  // Day 9: live availability is checked asynchronously below.
  var form = document.getElementById('resform');
  if (form) {
    var f = function (id) { return document.getElementById(id); }, st = f('astatus'), t2;
    var draftKey = 'restaurantly.booking.preferences.v1';
    var draftFields = ['restaurant_id', 'reservation_date', 'reservation_time', 'party_size'];
    try {
      var savedDraft = JSON.parse(localStorage.getItem(draftKey) || 'null');
      if (savedDraft && Number(form.dataset.ignore || 0) === 0) {
        draftFields.forEach(function (id) {
          var field = f(id);
          if (field && savedDraft[id] !== undefined && savedDraft[id] !== '') field.value = savedDraft[id];
        });
      }
    } catch (storageError) {
      // Storage may be disabled; the booking form remains fully usable.
    }
    var saveDraft = function () {
      var draft = {};
      draftFields.forEach(function (id) { draft[id] = f(id).value; });
      try { localStorage.setItem(draftKey, JSON.stringify(draft)); } catch (storageError) {}
    };
    draftFields.forEach(function (id) {
      f(id).addEventListener('change', saveDraft);
      f(id).addEventListener('input', saveDraft);
    });
    var clearDraft = document.getElementById('clear-booking-draft');
    if (clearDraft) clearDraft.addEventListener('click', function () {
      try { localStorage.removeItem(draftKey); } catch (storageError) {}
      draftFields.forEach(function (id) { f(id).value = ''; });
      st.textContent = 'Saved selection cleared.';
    });
    form.addEventListener('submit', function () {
      if (form.checkValidity()) {
        try { localStorage.removeItem(draftKey); } catch (storageError) {}
      }
    });
    f('reservation_date').min = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    var check = function () {
      if (!f('restaurant_id').value || !f('reservation_date').value || !f('reservation_time').value || !f('party_size').value) return;
      clearTimeout(t2);
      t2 = setTimeout(function () {
        st.textContent = 'Checking availability...';
        api('api.php?action=availability&restaurant_id=' + encodeURIComponent(f('restaurant_id').value) + '&date=' + encodeURIComponent(f('reservation_date').value) +
            '&time=' + encodeURIComponent(f('reservation_time').value) + '&size=' + encodeURIComponent(f('party_size').value) + '&ignore=' + encodeURIComponent(form.dataset.ignore))
          .then(function (j) { st.textContent = j.data.count ? j.data.count + ' table(s) available for your party.' : 'Fully booked at that time. Try another time.'; })
          .catch(function (e) { st.textContent = 'Could not check availability: ' + e.message; });
      }, 300);
    };
    ['restaurant_id', 'reservation_date', 'reservation_time', 'party_size'].forEach(function (id) { f(id).addEventListener('change', check); });
    check();
  }

  // Staff: change status via Fetch (the normal form still works without JavaScript)
  document.querySelectorAll('select[data-status]').forEach(function (sel) {
    var prev = sel.value, row = sel.closest('tr');
    var go = sel.form.querySelector('button'); if (go) go.hidden = true;
    sel.addEventListener('change', function () {
      sel.disabled = true;
      api('api.php?action=status', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
        body: JSON.stringify({ id: Number(sel.form.elements.id.value), status: sel.value }) })
        .then(function (j) { prev = j.data.status; var b = row.querySelector('.badge'); b.textContent = prev; b.className = 'badge ' + prev; })
        .catch(function (e) { sel.value = prev; alert('Could not update: ' + e.message); })
        .finally(function () { sel.disabled = false; });
    });
  });
})();
