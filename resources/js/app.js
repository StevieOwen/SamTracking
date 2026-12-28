import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Register SAMTRACKING service worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker
            .register('/sw.js')
            .then((registration) => {
                console.log(
                    'SAMTRACKING service worker registered:',
                    registration.scope
                );
            })
            .catch((error) => {
                console.error(
                    'SAMTRACKING service worker registration failed:',
                    error
                );
            });
    });
}