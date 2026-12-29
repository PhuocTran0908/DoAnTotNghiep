$("body").on("change", "#language", function (e) {
    $.ajax({
        headers: { "X-CSRF-TOKEN": token_homepage },
        url: urlLanguage,
        type: "post",
        data: {
            lang: e.target.value,
        },
        dataType: "json",
        success: function (response) {
            if (response.success) {
                var currentPath = window.location.pathname;
                window.location.href = "/";
            }
        },
    });
});
