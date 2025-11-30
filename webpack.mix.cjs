const mix = require('laravel-mix');

// Compilar CSS con Tailwind
mix.postCss('resources/css/app.css', 'public/css', [
    require('tailwindcss'),
]);

// Configuraciones adicionales
mix.options({
    processCssUrls: false,
});

if (mix.inProduction()) {
    mix.version();
}