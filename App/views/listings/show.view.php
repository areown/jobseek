<?= loadPartial('head'); ?>
<?= loadPartial('navbar'); ?>

<!-- =========================================================
     LISTING DETAILS PAGE
========================================================= -->

<section class="listing-page">

  <!-- Back Button -->
  <a href="/listings" class="listing-back-btn">
    <i class="fa fa-arrow-left"></i>
    Back to Listings
  </a>

  <!-- Main Card -->
  <div class="listing-card">

    <?= loadPartial('message') ?>

    <!-- Header -->
    <div class="listing-header">

      <div>
        <h1 class="listing-title">
          <?= $listing->title ?>
        </h1>

        <p class="listing-author">
          Posted by
          <span>
            <?= $listing->name ?? 'Unknown User' ?>
          </span>
        </p>
      </div>

      <!-- Owner Actions -->
      <?php if (Framework\Authorization::isOwner($listing->user_id)) : ?>

        <div class="listing-actions">

          <a
            href="/listings/edit/<?= $listing->id ?>"
            class="listing-edit-btn">

            <i class="fa fa-pen"></i>
            Edit
          </a>

          <!-- Delete -->
          <form method="POST">

            <input
              type="hidden"
              name="_method"
              value="DELETE">

            <button
              type="submit"
              class="listing-delete-btn">

              <i class="fa fa-trash"></i>
              Delete

            </button>

          </form>

        </div>

      <?php endif; ?>

    </div>

    <!-- Description -->
    <div class="listing-description">

      <p>
        <?= $listing->description ?>
      </p>

    </div>

    <!-- Meta Info -->
    <div class="listing-meta">

      <div class="listing-meta-item">
        <span>Salary</span>
        <strong>
          <?= formatSalary($listing->salary) ?>
        </strong>
      </div>

      <div class="listing-meta-item">
        <span>Location</span>
        <strong>
          <?= $listing->city ?>, <?= $listing->state ?>
        </strong>
      </div>

      <?php if (!empty($listing->tags)) : ?>

        <div class="listing-meta-item">
          <span>Tags</span>

          <div class="listing-tags">

            <?php foreach (explode(',', $listing->tags) as $tag): ?>

              <span class="listing-tag">
                <?= trim($tag) ?>
              </span>

            <?php endforeach; ?>

          </div>

        </div>

      <?php endif; ?>

    </div>

  </div>

</section>


<!-- =========================================================
     JOB DETAILS
========================================================= -->

<section class="job-details-section">

  <div class="job-details-card">

    <h1 class="listing-title">
      Job Details
    </h1>

    <!-- Requirements -->
    <div class="job-details-block">

      <h3>
        Requirements
      </h3>

      <p>
        <?= $listing->requirements ?>
      </p>

    </div>

    <!-- Benefits -->
    <div class="job-details-block">

      <h3>
        Benefits
      </h3>

      <p>
        <?= $listing->benefits ?>
      </p>

    </div>

  </div>

  <!-- Apply -->
  <div class="apply-box">

    <p class="apply-note">
      Put
      <strong>"Job Application"</strong>
      as the subject of your email and attach your resume.
    </p>

    <a
      href="mailto:<?= $listing->email ?>"
      class="apply-btn">

      <i class="fa fa-paper-plane"></i>
      Apply Now

    </a>

  </div>

</section>

<?= loadPartial('bottom-banner'); ?>
<?= loadPartial('footer'); ?>