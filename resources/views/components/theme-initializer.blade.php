<script>
    try {
        const theme = localStorage.getItem('psa-theme');
        if (theme === 'light' || theme === 'dark') document.documentElement.dataset.theme = theme;
        else if (window.matchMedia('(prefers-color-scheme: dark)').matches) document.documentElement.dataset.theme = 'dark';
    } catch {}
</script>
