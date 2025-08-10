jQuery(document).ready(function ($) {

	/**
	 * Show or hide Google Tracking ID field
	 */
	(function googleToogle() {
		var wlGoogleCheckbox = $('input[name="google_script"]');
		var wlGoogleTrackingRow = $('#google_analytics');

		if (wlGoogleCheckbox.is(':checked')) {
			wlGoogleTrackingRow.show();
		} else {
			wlGoogleTrackingRow.hide();
		}

		wlGoogleCheckbox.on('click', function () {
			wlGoogleTrackingRow.toggle();
		})
	})()

});