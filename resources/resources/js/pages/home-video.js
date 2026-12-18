/* Home page: "How It Works?" video modal.
   Markup: components/home/dream-job-search.blade.php (#howItWorksModal)
   The video file is loaded only when the modal opens, and stopped when it closes. */
const modal = document.getElementById('howItWorksModal');

if (modal) {
    const video = modal.querySelector('video');

    modal.addEventListener('shown.bs.modal', () => {
        if (!video.getAttribute('src')) video.setAttribute('src', video.dataset.src);
        video.play().catch(() => { /* autoplay blocked: the person presses play */ });
    });

    modal.addEventListener('hidden.bs.modal', () => {
        video.pause();
        video.removeAttribute('src');   // stops downloading
        video.load();
    });
}
