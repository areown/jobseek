<?= loadPartial('head'); ?>
<?= loadPartial('navbar'); ?>
<?= loadPartial('showcase-search'); ?>
<?= loadPartial('top-banner'); ?>

<!-- Job Listings -->
<section>
    <div class="container mx-auto p-4 mt-4">
        <div class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3">Recent Jobs</div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <?php foreach ($listings as $listing) : ?>
                <!-- Job Listing 1: Software Engineer -->
                <div class="rounded-lg shadow-md bg-white job-card fade">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold">
                            <?= $listing->title ?>
                        </h2>
                        <p class="text-gray-700 text-lg mt-2">
                            <?= $listing->description ?>
                        </p>
                        <ul class="my-4 bg-gray-100 p-4 rounded">
                            <li class="mb-2"><strong><i class="fa-solid fa-money-bill-wave absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                     Salary: </strong> <?= formatSalary($listing->salary) ?></li>
                            <li class="mb-2">
                                <strong><i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                 Location: </strong><?= $listing->city  ?>, <?= $listing->state ?>
                                <span
                                    class="text-xs bg-blue-500 text-white rounded-full px-2 py-1 ml-2">Local</span>
                            </li>
                            <?php if (!empty($listing->tags)) : ?>
                                <li class="mb-2">
                                    <strong><i class="fa-solid fa-tags absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                         Tags: </strong> <?= $listing->tags ?>
                                </li>
                            <?php endif; ?>
                        </ul>
                        <a href="/listings/<?= $listing->id ?>"
                            class="block w-full text-center px-5 py-2.5 shadow-sm rounded border text-base font-medium text-indigo-700 bg-indigo-100 hover:bg-indigo-200">
                            Details
                        </a>
                    </div>
                </div>


            <?php endforeach; ?>
        </div>
</section>
<a
    href="/listings"
    class="block text-center bg-yellow-500 hover:bg-w text-black px-4 py-2 rounded hover:shadow-md transition duration-300">
    <i class="fa-solid fa-arrow-alt-circle-right"></i> Show All Jobs
</a>
<?= loadPartial('bottom-banner'); ?>
<?= loadPartial('footer'); ?>