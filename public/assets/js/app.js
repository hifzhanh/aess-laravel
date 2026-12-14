document.addEventListener('DOMContentLoaded', function () {
  // Show / hide password
  document.querySelectorAll('.pw-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = btn.parentElement.querySelector('input');
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Hide' : 'Show';
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    });
  });

  // NGO role shows the organisation field
  var orgField = document.getElementById('org-field');
  var roles = document.querySelectorAll('input[name="role"]');
  if (orgField && roles.length) {
    var sync = function () {
      var ngo = document.querySelector('input[name="role"]:checked');
      orgField.hidden = !(ngo && ngo.value === 'ngo');
    };
    roles.forEach(function (r) { r.addEventListener('change', sync); });
    sync();
  }
});

// Profile: search and filter the children table
(function () {
    var q = document.getElementById('kid-search'), f = document.getElementById('kid-filter');
    if (!q || !f) { return; }
    function run() {
        document.querySelectorAll('.kid-table tbody tr').forEach(function (r) {
            r.hidden = r.dataset.search.indexOf(q.value.toLowerCase()) < 0 || (f.value !== '' && r.dataset.risk !== f.value);
        });
    }
    q.addEventListener('input', run); f.addEventListener('change', run);
})();
