function initChangeTariffForm(changeTariffUrl) {
    $('#change-tariff-btn').on('click', function () {
        $.get(changeTariffUrl, function (data) {
            $('#tariff-modal').html(data);

            var modalEl = document.getElementById('change-tariff-modal');
            var modal = new bootstrap.Modal(modalEl);
            modal.show();

            $('#change-tariff-form').off('beforeSubmit').on('beforeSubmit', function () {
                var form = $(this);

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function (response) {
                        var alertContainer = $('#change-tariff-alert');

                        if (response.success) {

                            setTimeout(function () {
                                modal.hide();
                                location.reload();
                            }, 1000);

                        } else {
                            alertContainer.html('<div class="alert alert-danger">' + response.message + '</div>');
                        }
                    }
                });

                return false;
            });
        });
    });
}
