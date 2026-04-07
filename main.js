document.addEventListener('DOMContentLoaded', function() {
    var form = document.querySelector('.form-card form');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        var ok = true;
        ['title','author'].forEach(function(name) {
            var input = form.querySelector('[name="'+name+'"]');
            if (input && !input.value.trim()) {
                input.style.borderColor = '#E24B4A'; ok = false;
            } else if (input) { input.style.borderColor = ''; }
        });
        var cat = form.querySelector('[name="category"]');
        if (cat && !cat.value) { cat.style.borderColor = '#E24B4A'; ok = false; }
        else if (cat) { cat.style.borderColor = ''; }
        var year = form.querySelector('[name="year"]');
        if (year && year.value) {
            var y = parseInt(year.value);
            if (y < 1000 || y > 2099) { year.style.borderColor = '#E24B4A'; ok = false; }
            else { year.style.borderColor = ''; }
        }
        if (!ok) e.preventDefault();
    });
});
