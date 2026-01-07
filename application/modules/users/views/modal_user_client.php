<?php $this->layout->load_view('clients/jquery_client_lookup'); ?>

<script type="text/javascript">
    $(function () {
        $('#btn_user_client').on('click', function () {
            $.post("<?php echo site_url('users/ajax/save_user_client'); ?>", {
                user_id: '<?php echo $id; ?>',
                client_name: $('#client_name').val()
            }, function (data) {

                $('#div_user_client_table').load('<?php echo site_url('users/ajax/load_user_client_table'); ?>', {user_id: '<?php echo $id; ?>'}, function(){
                    $('#add-user-client').modal('hide');
                });
            });

        });

        $().ready(function () {
            $("[name='client_name']").select2({
                createSearchChoice: function (term, data) {
                    if ($(data).filter(function () {
                        return this.text.localeCompare(term) === 0;
                    }).length === 0) {
                        return {id: term, text: term};
                    }
                },
                multiple: false,
                allowClear: true,
                dropdownAutoWidth : !0,
                width : "100%",
                dropdownParent: $('#add-user-client'),
                data: [
                    <?php
                    $i=0;
                    foreach ($clients as $client){
                        echo "{
                        id: '".str_replace("'","\'",$client->client_name)."',
                        text: '".str_replace("'","\'",$client->client_name)."'
                        }";
                        if (($i+1) != count($clients)) echo ',';
                        $i++;
                    }
                    ?>
                ]
            });
            $("#client_name").focus();
        });
    });

</script>

<div class="modal fade" id="add-user-client" tabindex="-1" style="display: none;" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="modal_add_user_client">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3><?php echo lang('add_client'); ?></h3>
                    <a data-dismiss="modal" class="close"><i class="zmdi zmdi-close"></i></a>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group form-group--float">
                                <label class="control-label"><?php echo lang('client'); ?>: </label>
                                <input type="text" name="client_name" id="client_name" class="form-control"
                                       autocomplete="off">
                                <i class="form-group__bar"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <div class="btn-group">
                        <button class="btn btn-danger" type="button" data-dismiss="modal">
                            <i class="zmdi zmdi-mail-reply"></i> <?php echo lang('cancel'); ?>
                        </button>
                        <button class="btn btn-success" id="btn_user_client" type="button">
                            <i class="zmdi zmdi-check"></i> <?php echo lang('submit'); ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>