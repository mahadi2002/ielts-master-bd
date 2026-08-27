import { defineConfig } from 'vite';
import { resolve } from 'node:path';

/**
 * Minimal build step — CSS/JS only, no framework. This app is hand-rolled
 * PHP with vanilla JS views; Vite here just minifies the hand-written
 * source files (public/assets/js/*.js, public/assets/css/app.css) into
 * public/assets/dist/, it does not restructure or bundle anything else.
 * Source files stay in place and are still what a fresh checkout has
 * before `npm install && npm run build` — only the layouts/partial that
 * reference `asset('dist/...')` need the built output to exist.
 *
 * `asset()` in app/Core/Helpers.php already appends `?v=<filemtime>` to
 * whatever path a view references, so output filenames are left plain
 * (unhashed) rather than content-hashed — one less thing to keep in sync
 * between this config and the PHP views, and no manifest.json to parse.
 *
 * Four independent JS entries (no shared imports between them, so Rollup
 * emits exactly one file per entry — app.js is the global script loaded on
 * every page, the other three are the per-page scripts each view opts into
 * via `$this->layout(..., ['scripts' => ['quiz.js']])`).
 */
export default defineConfig({
  root: '.',
  // outDir (public/assets/dist) sits inside Vite's default publicDir
  // (<root>/public). With publicDir copying left on, Vite copies public/
  // into outDir — which is itself under public/ — so the copy walks into
  // its own output as it writes, recursing into public/assets/dist/assets/
  // dist/assets/dist/... until something gives out. This app doesn't need
  // Vite to copy static files at all (PHP serves public/ directly), so
  // publicDir copying is disabled outright rather than merely relocated.
  publicDir: false,
  build: {
    outDir: 'public/assets/dist',
    emptyOutDir: true,
    assetsDir: '.',
    minify: 'esbuild',
    sourcemap: false,
    rollupOptions: {
      input: {
        app: resolve(__dirname, 'public/assets/js/app.js'),
        otp: resolve(__dirname, 'public/assets/js/otp.js'),
        quiz: resolve(__dirname, 'public/assets/js/quiz.js'),
        session: resolve(__dirname, 'public/assets/js/session.js'),
        style: resolve(__dirname, 'public/assets/css/app.css'),
      },
      output: {
        // A CSS-only rollup input still produces a JS chunk (Rollup's css
        // plugin emits an empty module for it). Naming strictly by chunk
        // name (not a static template) keeps every JS entry's own filename
        // reserved for its real bundle regardless of internal processing
        // order; the empty 'style' placeholder (dropped by Rollup since it
        // has no content) never contends for any of those names.
        entryFileNames: '[name].js',
        assetFileNames: 'app.css',
      },
    },
  },
});
