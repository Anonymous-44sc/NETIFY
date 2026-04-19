import './bootstrap';

// Smooth hover glow (future enhancement ready)
// document.querySelectorAll('.package-card, .service-card').forEach(card => {
//     card.addEventListener('mousemove', e => {
//         const rect = card.getBoundingClientRect()
//         const x = e.clientX - rect.left
//         const y = e.clientY - rect.top

//         card.style.backgroundPosition = `${x}px ${y}px`
//     })
// })

const bg = document.getElementById("scroll-bg");

document.querySelectorAll(".faq-question").forEach((btn) => {
    btn.addEventListener("click", () => {
        const item = btn.parentElement;

        document.querySelectorAll(".faq-item").forEach((el) => {
            if (el !== item) el.classList.remove("active");
        });

        item.classList.toggle("active");
    });
});
