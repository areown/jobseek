<!-- Top Banner -->
<section class="bg-blue-900 text-white py-6 text-center">
    <div class="container mx-auto">
        <h2 class="text-3xl font-semibold">Unlock Your Career Potential</h2>
        <p class="text-lg mt-2">
            Discover the perfect job opportunity for you.
        </p>

        <!-- Buttons -->
        <div class="flex flex-wrap justify-center gap-4">

            <!-- Browse Jobs -->
            <a href="/listings"
                class="bg-lime-400 hover:bg-lime-500 text-slate-900 font-bold px-8 py-4 rounded-xl transition shadow-lg">
                Browse Jobs
            </a>

            <!-- Show ONLY if user is NOT logged in -->
            <?php if (!Framework\Session::has('user')) : ?>
                <a href="/register"
                    class="bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md text-white font-semibold px-8 py-4 rounded-xl transition">
                    Create Account
                </a>
            <?php endif; ?>

        </div>

    </div>
</section>