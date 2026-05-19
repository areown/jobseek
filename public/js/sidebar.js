function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");

    sidebar.classList.toggle("collapsed");
    document.body.classList.toggle("collapsed");
}

/* Dark mode */
function toggleDarkMode() {
    document.body.classList.toggle("dark");
}

function createParticles() {
    const container = document.getElementById("particles");

    for (let i = 0; i < 40; i++) {
        let p = document.createElement("div");
        p.classList.add("particle");

        p.style.left = Math.random() * 100 + "vw";
        p.style.animationDuration = (3 + Math.random() * 5) + "s";
        p.style.opacity = Math.random();

        container.appendChild(p);
    }
}

createParticles();

const keywords = document.querySelector("input[name='keywords']");
const suggestions = document.getElementById("suggestions");

const sampleData = [
    "Software Engineer",
    "UI Designer",
    "Project Manager",
    "UX Designer",
    "Marketing Specialist",
    "Data Analyst"
];

keywords.addEventListener("input", function () {
    let value = this.value.toLowerCase();

    suggestions.innerHTML = "";

    if (value === "") {
        suggestions.style.display = "none";
        return;
    }

    let filtered = sampleData.filter(item =>
        item.toLowerCase().includes(value)
    );

    filtered.forEach(item => {
        let div = document.createElement("div");
        div.textContent = item;

        div.onclick = () => {
            keywords.value = item;
            suggestions.style.display = "none";
        };

        suggestions.appendChild(div);
    });

    suggestions.style.display = "block";
});

function revealOnScroll() {
    const elements = document.querySelectorAll(".fade");

    elements.forEach(el => {
        const top = el.getBoundingClientRect().top;

        if (top < window.innerHeight - 100) {
            el.classList.add("show");
        }
    });
}

window.addEventListener("scroll", revealOnScroll);
revealOnScroll();