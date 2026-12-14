// Pop-ups for edit child, delete child and add behaviour record.
// Without JavaScript the normal pages still work.
(function () {
    if (!window.HTMLDialogElement) { return; }

    function popup(title, content) {
        var d = document.createElement('dialog');
        d.className = 'pop';
        d.innerHTML = '<div class="pop-head"><h2></h2><button type="button" class="pop-x" aria-label="Close">&times;</button></div>';
        d.querySelector('h2').textContent = title;
        d.appendChild(content);
        d.querySelector('.pop-x').onclick = function () { d.close(); };
        document.body.appendChild(d);
        return d;
    }

    // Edit child: load the form from child-form.php
    document.querySelectorAll('a[href^="child-form.php?id="]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            fetch(link.href).then(function (r) { return r.text(); }).then(function (html) {
                var card = new DOMParser().parseFromString(html, 'text/html').querySelector('.edit-card');
                if (!card) { location.href = link.href; return; }
                card.querySelector('a.btn-ghost').addEventListener('click', function (ev) {
                    ev.preventDefault(); ev.target.closest('dialog').close();
                });
                var d = popup('Edit Child Profile', card);
                d.addEventListener('close', function () { d.remove(); });
                d.showModal();
            }).catch(function () { location.href = link.href; });
        });
    });

    // Delete child: confirm in a pop-up
    document.querySelectorAll('details.del').forEach(function (box) {
        var d = null;
        box.querySelector('summary').addEventListener('click', function (e) {
            e.preventDefault();
            if (!d) { d = popup('Delete Child', box.querySelector('form')); }
            d.showModal();
        });
    });

    // Behaviour: the add form opens from a button
    var form = document.querySelector('form.panel');
    if (form && form.querySelector('[name="log_date"]')) {
        var open = document.createElement('button');
        open.type = 'button'; open.className = 'btn'; open.textContent = '+ Add Record';
        form.before(open);
        var d = popup('Add Behaviour Record', form);
        open.onclick = function () { d.showModal(); };
    }
})();

// Screening: move to the next question after a mouse or touch choice
document.querySelectorAll('.auto-next label').forEach(function (l) {
    l.addEventListener('click', function () { setTimeout(function () { l.closest('form').requestSubmit(); }, 300); });
});
