const mix = require('laravel-mix');

mix.options({ processCssUrls: false })
   .js('resources/js/main.js', 'public/js/app.js')
   .sass('resources/sass/style.scss', 'public/css/style.css')
   .copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts')
   .sourceMaps();