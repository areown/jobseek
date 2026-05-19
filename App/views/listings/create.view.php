<?= loadPartial('head') ?>
<?= loadPartial('navbar') ?>

<!-- Post a Job Form Box -->
<section class="flex justify-center items-center mt-20">
    <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
        <h2 class="text-4xl text-center font-bold mb-4">Create Job Listing</h2>
        <form method="POST" action="/listings">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
                Job Info
            </h2>
            <?= loadPartial('errors', ['errors' => $errors ?? []]) ?>
            <div class="mb-4">
                <h6>Title</h6>
                <input
                    type="text"
                    name="title"
                    placeholder="e.g. Senior Software Engineer"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['title'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>Description</h6>
                <textarea
                    name="description"
                    placeholder="Describe the job responsibilities, requirements, and company culture."
                    class="w-full px-4 py-2 border rounded focus:outline-none"><?= $listing['description'] ?? '' ?></textarea>
            </div>
            <div class="mb-4">
                <h6>Salary</h6>
                <input
                    type="text"
                    name="salary"
                    placeholder="e.g. $90,000"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['salary'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>Requirements</h6>
                <input
                    type="text"
                    name="requirements"
                    placeholder="e.g. Bachelor's degree in Computer Science"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['requirements'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>Benefits</h6>
                <input
                    type="text"
                    name="benefits"
                    placeholder="e.g. Health Insurance, Paid Time Off"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['benefits'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>Tags</h6>
                <input
                    type="text"
                    name="tags"
                    placeholder="e.g. PHP, JavaScript, React"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['tags'] ?? '' ?>" />
            </div>
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
                Company Info & Location
            </h2>
            <div class="mb-4">
                <h6>Company Name</h6>
                <input
                    type="text"
                    name="company"
                    placeholder="e.g. Google, Microsoft"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['company'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>Address</h6>
                <input
                    type="text"
                    name="address"
                    placeholder="e.g. 123 Main Street"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['address'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>City</h6>
                <input
                    type="text"
                    name="city"
                    placeholder="e.g. San Francisco"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['city'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>State</h6>
                <input
                    type="text"
                    name="state"
                    placeholder="e.g. CA"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['state'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>Phone</h6>
                <input
                    type="text"
                    name="phone"
                    placeholder="+63 912 345 6789"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['phone'] ?? '' ?>" />
            </div>
            <div class="mb-4">
                <h6>Email</h6>
                <input
                    type="email"
                    name="email"
                    placeholder="e.g. careers@google.com"
                    class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['email'] ?? '' ?>" />
            </div>
            <button
                class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none">
                Save
            </button>
            <a
                href="/"
                class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">
                Cancel
            </a>
        </form>
    </div>
</section>
<?= loadPartial('bottom-banner') ?>