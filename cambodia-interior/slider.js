const hero = document.querySelector(".hero");
const line = document.querySelector(".hero__line-slider hr ");
const nextBtn = document.getElementById("next-btn");
let current = 1;

nextBtn.addEventListener("click", () => {
  current = current === 1 ? 2 : 1;
  hero.dataset.slide = current;
  line.style.transform = current === 1 ? "translateX(0)" : "translateX(100%)";
});
