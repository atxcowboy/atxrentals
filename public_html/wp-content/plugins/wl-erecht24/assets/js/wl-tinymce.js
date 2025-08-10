(function () {
	tinymce.create("tinymce.plugins.wl_erecht24_plugin", {

		//url argument holds the absolute url of our plugin directory
		init: function (aEditor, url) {


			aEditor.addButton('erecht24', {
				type: 'menubutton',
				text: 'eRecht24',
				icon: 'erecht24',
				menu: [
					{
						text: 'Impressum einfügen',
						onclick: function() {
							aEditor.insertContent('[impressum]');
						}
					},
					{
						text: 'Datenschutzerklärung einfügen',
						onclick: function() {
							aEditor.insertContent('[datenschutz]');
						}
					}
				]
			});

		},

		createControl: function (n, cm) {
			return null;
		},

		getInfo: function () {
			return {
				longname: "WL eRecht24 Plugin",
				author: "Weslink",
				version: "1.0.0"
			};
		}
	});

	tinymce.PluginManager.add("wl_erecht24_plugin", tinymce.plugins.wl_erecht24_plugin);
})();
