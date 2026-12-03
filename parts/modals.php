<?php
/**
 * Bootcamp theme: advanced search and share modals (Bootstrap 4 modal behaviour, theme styling).
 */
?>
<div class="modal fade bc-modal" id="adv-modal" tabindex="-1" role="dialog" aria-labelledby="adv-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form class="modal-content" action="index.php" method="get">
            <div class="modal-header">
                <div>
                    <span class="bc-section-kicker"><?= __('Catalogue'); ?></span>
                    <h2 class="modal-title" id="adv-modal-title"><?= __('Advanced Search'); ?></h2>
                </div>
                <button type="button" class="bc-modal-close" data-dismiss="modal" aria-label="<?= bc_e(__('Close')); ?>"><?= bc_icon('close', 18); ?></button>
            </div>
            <div class="modal-body">
                <div class="bc-form-grid">
                    <div class="bc-field">
                        <label for="adv-titles"><?= __('Title'); ?></label>
                        <input type="text" name="title" id="adv-titles" placeholder="<?= bc_e(__('Enter title')); ?>">
                    </div>
                    <div class="bc-field">
                        <label for="adv-author"><?= __('Author(s)'); ?></label>
                        <input type="text" name="author" id="adv-author" placeholder="<?= bc_e(__('Enter author(s) name')); ?>">
                    </div>
                    <div class="bc-field">
                        <label for="adv-subject"><?= __('Subject(s)'); ?></label>
                        <input type="text" name="subject" id="adv-subject" placeholder="<?= bc_e(__('Enter subject')); ?>">
                    </div>
                    <div class="bc-field">
                        <label for="adv-isbn"><?= __('ISBN/ISSN'); ?></label>
                        <input type="text" name="isbn" id="adv-isbn" placeholder="<?= bc_e(__('Enter ISBN/ISSN')); ?>">
                    </div>
                    <div class="bc-field">
                        <label for="adv-publishyear"><?= __('Publish Year'); ?></label>
                        <input type="text" name="publishyear" id="adv-publishyear" inputmode="numeric" placeholder="<?= bc_e(__('Enter publish year')); ?>">
                    </div>
                    <div class="bc-field">
                        <label for="adv-location"><?= __('Location'); ?></label>
                        <select id="adv-location" name="location"><?= commonList('location'); ?></select>
                    </div>
                    <div class="bc-field">
                        <label for="adv-gmd"><?= __('GMD'); ?></label>
                        <select id="adv-gmd" name="gmd"><?= commonList('gmd'); ?></select>
                    </div>
                    <div class="bc-field">
                        <label for="adv-coll-type"><?= __('Collection Type'); ?></label>
                        <select id="adv-coll-type" name="colltype"><?= commonList('collection'); ?></select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="reset" class="bc-button bc-button--ghost"><?= __('Reset'); ?></button>
                <button type="submit" name="search" value="search" class="bc-button"><?= __('Find Collection'); ?></button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade bc-modal" id="mediaSocialModal" tabindex="-1" role="dialog" aria-labelledby="media-social-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="media-social-title"><?= __('Where do you want to share?'); ?></h2>
                <button type="button" class="bc-modal-close" data-dismiss="modal" aria-label="<?= bc_e(__('Close')); ?>"><?= bc_icon('close', 18); ?></button>
            </div>
            <div id="mediaSocialModalBody" class="modal-body"></div>
        </div>
    </div>
</div>
