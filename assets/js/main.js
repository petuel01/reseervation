document.addEventListener('DOMContentLoaded', function(){
  // Initialize aria-expanded on toggles
  document.querySelectorAll('.nav-toggle').forEach(function(t){ t.setAttribute('aria-expanded','false'); });

  // Delegated click handler: toggles the closest nav-links for the clicked toggle
  document.addEventListener('click', function(e){
    var btn = e.target.closest('.nav-toggle');
    if (!btn) return; // not a toggle click

    // prefer admin sidebar nav, then nav-container
    var sidebar = btn.closest('.admin-sidebar');
    var nav = null;
    if (sidebar) {
      nav = sidebar.querySelector('.nav-links');
    } else {
      var container = btn.closest('.nav-container');
      nav = container ? container.querySelector('.nav-links') : document.querySelector('.nav-links');
    }
    if (!nav) return;

    // Toggle and set aria
    var willShow = !nav.classList.contains('show');
    nav.classList.toggle('show');
    btn.setAttribute('aria-expanded', willShow.toString());

    // stop propagation to avoid other delegated handlers
    e.stopPropagation();
  });

  // Smooth scroll for same-page anchors
  document.querySelectorAll('a[href^="#"]').forEach(function(a){
    a.addEventListener('click', function(e){
      var href = a.getAttribute('href');
      if (href.length > 1) {
        var el = document.querySelector(href);
        if (el) {
          e.preventDefault();
          el.scrollIntoView({behavior:'smooth',block:'start'});
          // close mobile nav
          document.querySelectorAll('.nav-links').forEach(function(n){ n.classList.remove('show'); });
        }
      }
    });
  });
  
  // Browse Gallery button (scroll to featured)
  var browseBtn = document.getElementById('browse-gallery');
  if (browseBtn) {
    browseBtn.addEventListener('click', function(e){
      e.preventDefault();
      var target = document.getElementById('featured');
      if (target) target.scrollIntoView({behavior:'smooth', block:'start'});
    });
  }

  // IntersectionObserver for fade-in animations
  var observer = new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
        // optional: unobserve for performance
        observer.unobserve(entry.target);
      }
    });
  }, {threshold:0.12});

  document.querySelectorAll('.fade-in, .fade-in-up').forEach(function(el){
    observer.observe(el);
  });

  // === Form UX helpers ===
  // Disable submit buttons after click to avoid duplicate submits
  document.addEventListener('submit', function(e){
    var form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    var submit = form.querySelector('button[type="submit"], input[type="submit"]');
    if (submit) {
      // basic client-side validation for reserve/contact forms
      if (form.classList.contains('reserve-form')){
        var name = form.querySelector('[name="name"]').value.trim();
        var contact = form.querySelector('[name="contact"]').value.trim();
        if (!name || !contact){
          e.preventDefault();
          alert('Please fill your name and contact details.');
          return;
        }
      }
      if (form.closest('form') && form.querySelector('[name="email"]')){
        var em = form.querySelector('[name="email"]').value.trim();
        if (em && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(em)){
          e.preventDefault();
          alert('Please enter a valid email address.');
          return;
        }
      }
      // disable to help prevent duplicate submits
      submit.setAttribute('disabled','disabled');
      submit.classList.add('disabled');
    }
  });

  // Show a small toast when ?success= is present
  (function(){
    var params = new URLSearchParams(window.location.search);
    if (params.has('success')){
      var msg = params.get('success');
      try {
        var toast = document.createElement('div');
        toast.className = 'site-toast';
        toast.textContent = msg;
        Object.assign(toast.style, {position:'fixed',bottom:'18px',right:'18px',background:'rgba(34,34,34,0.92)',color:'#fff',padding:'10px 14px',borderRadius:'8px',zIndex:99999,boxShadow:'0 10px 30px rgba(0,0,0,0.3)'});
        document.body.appendChild(toast);
        setTimeout(function(){ toast.style.opacity = '0'; toast.addEventListener('transitionend', function(){ toast.remove(); }); }, 3800);
      } catch (e) { /* ignore */ }
    }
  })();
});
