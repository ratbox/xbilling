let activeElement;

$("input, textarea").on("blur", function () {
	activeElement = this;
});

$(document).on("adspect:draw", function () {
	$("[data-insert]").on("click", function () {
		if (activeElement instanceof HTMLInputElement || activeElement instanceof HTMLTextAreaElement) {
			const value = activeElement.value;
			const start = activeElement.selectionStart;
			const end = activeElement.selectionEnd;

			if (typeof value === "string" && typeof start == "number" && typeof end == "number")
				activeElement.value = value.substring(0, start) + $(this).data("insert") + value.substring(end);
		}
	});
});
