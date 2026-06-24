// Smooth scroll enhancement for in-page anchor links
document.querySelectorAll('a[href^="index.php#"], a[href^="#"]').forEach(anchor => {
  anchor.addEventListener("click", function (e) {
    const targetId = this.getAttribute("href").split("#")[1];
    const target = document.getElementById(targetId);

    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: "smooth" });
    }
  });
});

// Navbar: tighten padding once the page is scrolled past the hero
const mainNav = document.getElementById('mainNav');
if (mainNav) {
  const onScroll = () => {
    mainNav.style.padding = window.scrollY > 40 ? '8px 0' : '14px 0';
  };
  window.addEventListener('scroll', onScroll);
  onScroll();
}
