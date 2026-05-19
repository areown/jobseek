<!-- Showcase -->
<section>
    <div class="bg-blue-900 text-white mt-10"></div>
</section>
<section
    class="showcase relative bg-cover bg-center bg-no-repeat h-72 flex items-center">
    <div id="particles"></div>
    <div class="overlay"></div>
    <div class="container mx-auto text-center z-10">
        <h2 class="text-4xl text-white font-bold">Find Your Dream Job</h2>
        <a class="bg-lime-400 hover:bg-lime-500 text-slate-900 font-bold px-8 py-4 rounded-xl transition shadow-lg">
            Discover opportunities that match your skills and passion.
        </a>
        <form method="GET" action="/listings/search" class="mb-4 block mx-5 md:mx-auto">
            <input
                type="text"
                name="keywords"
                placeholder="Keywords"
                class="w-full md:w-auto mb-2 px-4 py-2 focus:outline-none" />
            <input
                type="text"
                name="location"
                placeholder="Location"
                class="w-full md:w-auto mb-2 px-4 py-2 focus:outline-none" />
            <button
                class="w-full md:w-auto bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 focus:outline-none">
                <i class="fa fa-search"></i> Search
            </button>
        </form>
    </div>
</section>

<section class="carousel">
    <div class="carousel-track">
        <div class="job">Frontend Developer</div>
        <div class="job">UI/UX Designer</div>
        <div class="job">Data Analyst</div>
        <div class="job">Software Engineer</div>
        <div class="job">Marketing Lead</div>
        <div class="job">Backend Developer</div>
        <div class="job">Ai Engineer</div>
        <div class="job">Product Manager</div>
        <div class="job">DevOps Engineer</div>
        <div class="job">Web Developer</div>
    </div>
</section>