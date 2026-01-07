<div class="listview listview--bordered mb-3">
    <?php $count = 0; foreach ($client_notes as $client_note) { $count++; ?>
    <div class="listview__item">
        <div class="checkbox checkbox--char todo__item">
            <label class="checkbox__char bg-blue" for="custom-checkbox-1"><?= $count; ?></label>

            <div class="listview__content">
                <div class="listview__heading"><?php echo nl2br($client_note->client_note); ?></div>
                <p>
                    <?php
                    if($client_note->client_note_date != '0000-00-00'){
                         echo date('l, F d, Y', strtotime($client_note->client_note_date));
                    }
                    ?>
                </p>
            </div>
        </div>
    </div>
    <?php } ?>
</div>