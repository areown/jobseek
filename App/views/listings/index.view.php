<?= loadPartial('head') ?>
<?= loadPartial('navbar') ?>

<!-- Job Listings -->
<section class="bg-blue-900 text-white py-6 text-center">
    <div class="container mx-auto">
        <div class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3"><?php if (!empty($keywords) || !empty($location)): ?>
                Search Results for "<?= htmlspecialchars($keywords ?? '') ?>" in "<?= htmlspecialchars($location ?? '') ?>"
            <?php else: ?>
                All Jobs
            <?php endif; ?>
        </div>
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
    </div>
</section>
<section>
    <div class="container mx-auto p-4 mt-4">

        <?= loadPartial('message') ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <?php foreach ($listings as $listing) : ?>
                <div class="rounded-lg shadow-md bg-white">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2"> <?= $listing->title ?></h2>
                        <ul>
                            <li class="m-2"><strong><i class="fa-solid fa-building absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                </strong> <?= $listing->company ?></li>
                        </ul>
                        <p class="text-gray-700 text-lg mt-2">
                            <?= $listing->description ?>
                        </p>
                        <ul class="my-4 bg-gray-100 p-4 rounded">
                            <li class="mb-2"><strong><i class="fa-solid fa-money-bill-wave absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    Salary: </strong> <?= formatSalary($listing->salary) ?></li>
                            <li class="mb-2">
                                <strong><i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                    Location: </strong> <?= $listing->city ?>, <?= $listing->state ?>
                                <span class="text-xs bg-blue-500 text-white rounded-full px-2 py-1 ml-2">Local</span>
                            </li>
                            <?php if (!empty($listing->tags)) : ?>
                                <li class="mb-2">
                                    <strong><i class="fa-solid fa-tags absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                        Tags: </strong> <?= $listing->tags ?>
                                </li>
                            <?php endif; ?>
                        </ul>
                        <a href="/listings/<?= $listing->id ?>" class="block w-full text-center px-5 py-2.5 shadow-sm rounded border text-base font-medium text-indigo-700 bg-indigo-100 hover:bg-indigo-200 mb-2">
                            Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= loadPartial('bottom-banner') ?>
<?= loadPartial('footer') ?>