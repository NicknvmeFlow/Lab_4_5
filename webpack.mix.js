const mix = require('laravel-mix');

mix.js('resources/js/main.js', 'public/js')
   .sass('resources/scss/styles.scss', 'public/css')
   .copy('node_modules/@fortawesome/fontawesome-free/css/all.min.css', 'public/css/fontawesome.css')
   .copyDirectory('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts')
   .options({
       processCssUrls: false,
       // Bootstrap встраивает SVG в data-URI; svgo не разбирает такие строки
       // и выдаёт предупреждения при минификации.
       cssNano: {
           svgo: false
       }
   });
