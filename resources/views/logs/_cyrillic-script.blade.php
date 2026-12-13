<script>
(() => {
    const DIGRAPHS = { lj: 'љ', nj: 'њ', 'dž': 'џ', dj: 'ђ' };
    const SINGLE = {
        a: 'а', b: 'б', v: 'в', g: 'г', d: 'д', 'đ': 'ђ', e: 'е', 'ž': 'ж', z: 'з', i: 'и',
        j: 'ј', k: 'к', l: 'л', m: 'м', n: 'н', o: 'о', p: 'п', r: 'р', s: 'с', t: 'т',
        'ć': 'ћ', u: 'у', f: 'ф', h: 'х', c: 'ц', 'č': 'ч', 'š': 'ш',
    };
    const KEEP = new Set([
        'login', 'logout', 'laravel', 'docker', 'compose', 'github', 'gitlab', 'git', 'mysql', 'php',
        'html', 'css', 'javascript', 'js', 'vue', 'react', 'bootstrap', 'composer', 'npm', 'commit',
        'push', 'pull', 'branch', 'merge', 'frontend', 'backend', 'debug', 'deploy', 'vscode',
        'nginx', 'apache', 'localhost',
    ]);

    const shouldKeep = (word) => {
        if (/[\d_]/.test(word)) return true;
        if (/[qwxyQWXY]/.test(word)) return true;
        if (word.length > 1 && word === word.toUpperCase()) return true;
        if (/^.+\p{Lu}/u.test(word)) return true;
        return KEEP.has(word.toLowerCase());
    };

    const convertWord = (word) => {
        let out = '';
        for (let i = 0; i < word.length; i++) {
            const pair = word.slice(i, i + 2);
            const digraph = DIGRAPHS[pair.toLowerCase()];
            if (digraph) {
                out += pair[0] !== pair[0].toLowerCase() ? digraph.toUpperCase() : digraph;
                i++;
                continue;
            }
            const ch = word[i];
            const cyr = SINGLE[ch.toLowerCase()];
            out += cyr ? (ch !== ch.toLowerCase() ? cyr.toUpperCase() : cyr) : ch;
        }
        return out;
    };

    const convertText = (text) => text.replace(
        /(https?:\/\/\S+|www\.\S+|\S+@\S+\.\S+)|([\p{L}\p{N}_]+)/gu,
        (match, link, word) => (link ? link : (shouldKeep(word) ? word : convertWord(word)))
    );

    const needsWarning = (text) => text.length >= 80
        && /[A-Za-z]/.test(text)
        && !/[čćšžđČĆŠŽĐ]/.test(text)
        && !/[\u0400-\u04FF]/.test(text);

    document.querySelectorAll('[data-cyrillic-target]').forEach((button) => {
        const id = button.dataset.cyrillicTarget;
        const field = document.getElementById(id);
        const warning = document.querySelector('[data-cyrillic-warning="' + id + '"]');
        const refresh = () => warning.classList.toggle('d-none', !needsWarning(field.value));

        field.addEventListener('input', refresh);
        button.addEventListener('click', () => {
            field.value = convertText(field.value);
            refresh();
            field.focus();
        });
        refresh();
    });
})();
</script>