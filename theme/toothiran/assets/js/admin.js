/* Toothiran theme settings screen: tabs, repeaters, media picker, colour picker */
jQuery(function ($) {
	// tabs (remember last)
	var $tabs = $('.ti-tabs a'), $panels = $('.ti-panel');
	function show(id) {
		$tabs.removeClass('nav-tab-active').filter('[href="' + id + '"]').addClass('nav-tab-active');
		$panels.hide().filter(id).show();
		try { localStorage.setItem('ti_tab', id); } catch (e) {}
	}
	$tabs.on('click', function (e) { e.preventDefault(); show($(this).attr('href')); });
	try { var last = localStorage.getItem('ti_tab'); if (last && $panels.filter(last).length) show(last); } catch (e) {}

	$('.ti-color').wpColorPicker();

	// media picker
	$(document).on('click', '.ti-pick', function (e) {
		e.preventDefault();
		var $box = $(this).closest('.ti-img');
		var frame = wp.media({ title: 'انتخاب تصویر', multiple: false, library: { type: 'image' } });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			$box.find('.ti-img-url').val(a.url);
			$box.find('.ti-prev').html('<img src="' + a.url + '" alt="">');
		});
		frame.open();
	});
	$(document).on('click', '.ti-clear', function (e) {
		e.preventDefault();
		var $box = $(this).closest('.ti-img');
		$box.find('.ti-img-url').val(''); $box.find('.ti-prev').empty();
	});
	$(document).on('input', '.ti-img-url', function () {
		var v = $(this).val(); $(this).closest('.ti-img').find('.ti-prev').html(v ? '<img src="' + v + '" alt="">' : '');
	});

	// repeaters
	function reindex($rep) {
		var name = $rep.data('name');
		$rep.children('.ti-rows').children('.ti-row').each(function (i) {
			$(this).find('[name]').each(function () {
				var n = $(this).attr('name');
				if (n.indexOf(name + '[') === 0) {
					$(this).attr('name', n.replace(/^(.*?\[)(?:\d+|__i__)(\].*)$/, function (m, a, b) { return name + '[' + i + b.replace(/^\]/, ']'); }));
				}
			});
		});
	}
	$('.ti-rep').each(function () { $(this).children('.ti-rows').sortable({ handle: '.ti-handle', update: function () { reindex($(this).closest('.ti-rep')); } }); });
	$(document).on('click', '.ti-add', function () {
		var $rep = $(this).closest('.ti-rep'), tpl = $rep.children('.ti-tpl').html();
		var idx = $rep.children('.ti-rows').children().length + Date.now() % 100000;
		var $row = $(tpl.replace(/__i__/g, idx));
		$rep.children('.ti-rows').append($row);
		$row.find('.ti-color').wpColorPicker();
		reindex($rep);
	});
	$(document).on('click', '.ti-del', function () {
		var $rep = $(this).closest('.ti-rep');
		$(this).closest('.ti-row').remove(); reindex($rep);
	});
	$(document).on('input', '.ti-row .ti-rb .ti-f:first-child input', function () {
		$(this).closest('.ti-row').find('.ti-rh b').text($(this).val() || 'مورد جدید');
	});
});
