function initHistoryModal(historyUrl) {
    $('#history-btn').off('click').on('click', function () {
        $.get(historyUrl, function (data) {
            $('#history-modal').html(data);
            var modalEl = document.getElementById('history-modal-content');
            if (modalEl) {
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        });
    });
}
