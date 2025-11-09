/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 */

function initializeDataTable(id, options) {
	const selector = "#" + id;
	options.drawCallback = function () {
		$(document).trigger("adspect:draw", [selector]);
	};
	$(selector).on("init.dt", function () {
		$(".dataTables_filter input[type=search]").on("input", function () {
			const $input = $(this);
			if ($input.val() === "") {
				$input.removeClass("input-highlight");
			} else {
				$input.addClass("input-highlight");
			}
		}).trigger("input");
	}).DataTable(options);
}

$(function () {
	$(window).on("resize", function () {
		if ("dataTable" in $.fn) {
			$.fn.dataTable.tables({api: true}).columns.adjust();
		}
	});
});

/*
 * vim: ts=4 sw=4 noet
 */
