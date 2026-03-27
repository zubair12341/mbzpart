// MB Parts Store — Admin JS
import "bootstrap";
import $ from "jquery";
window.$ = window.jQuery = $;

$(function () {
    /* ---- CSRF ---- */
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    /* ---- Flash alert auto-dismiss ---- */
    setTimeout(() => {
        $(".alert-dismissible").fadeOut(400);
    }, 5000);

    /* ---- Sidebar: collapse / expand submenus ---- */
    $(document).on("click", ".sidebar-link.has-sub", function (e) {
        e.preventDefault();
        const sub = $(this).next(".sidebar-submenu");
        const isOpen = sub.hasClass("open");
        // close all others
        $(".sidebar-submenu.open").removeClass("open").slideUp(180);
        $(".sidebar-link.has-sub.open").removeClass("open");
        if (!isOpen) {
            sub.addClass("open").slideDown(180);
            $(this).addClass("open");
        }
    });

    /* ---- Mobile sidebar toggle ---- */
    $(document).on("click", "#sidebar-toggle", function () {
        $(".admin-sidebar").toggleClass("open");
        $(".sidebar-overlay").toggleClass("show");
    });

    $(document).on("click", ".sidebar-overlay", function () {
        $(".admin-sidebar").removeClass("open");
        $(".sidebar-overlay").removeClass("show");
    });

    /* ---- Confirm delete ---- */
    $(document).on("click", ".btn-confirm-delete", function (e) {
        e.preventDefault();
        const form =
            $(this).closest("form") || $("#form-" + $(this).data("form"));
        const name = $(this).data("name") || "this item";
        if (
            confirm(
                `Are you sure you want to delete "${name}"? This cannot be undone.`,
            )
        ) {
            if (form.length) form.submit();
            else {
                $.ajax({ url: $(this).data("url"), method: "DELETE" })
                    .done((res) => {
                        showAdminToast(res.message || "Deleted.", "success");
                        location.reload();
                    })
                    .fail(() => showAdminToast("Delete failed.", "danger"));
            }
        }
    });

    /* ---- Toggle active/inactive via AJAX ---- */
    $(document).on("change", ".toggle-status", function () {
        const id = $(this).data("id");
        const url = $(this).data("url");
        const val = $(this).is(":checked") ? 1 : 0;
        $.post(url, { id, status: val }, function (res) {
            showAdminToast(res.message || "Status updated.", "success");
        }).fail(function () {
            showAdminToast("Update failed.", "danger");
        });
    });

    /* ---- Image preview on file select ---- */
    $(document).on("change", ".img-upload-input", function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        const target = $(this).data("preview")
            ? $($(this).data("preview"))
            : $(this).siblings(".img-preview");
        reader.onload = (e) => target.attr("src", e.target.result).show();
        reader.readAsDataURL(file);
    });

    /* ---- Admin toast helper ---- */
    window.showAdminToast = function (msg, type = "success") {
        const bg =
            {
                success: "#dcfce7",
                danger: "#fee2e2",
                warning: "#fef9c3",
                info: "#dbeafe",
            }[type] || "#f1f5f9";
        const tc =
            {
                success: "#15803d",
                danger: "#b91c1c",
                warning: "#a16207",
                info: "#1d4ed8",
            }[type] || "#374151";
        const id = "adm_toast_" + Date.now();
        $("body").append(`<div id="${id}" style="
            position:fixed;bottom:24px;right:24px;z-index:9999;
            background:${bg};color:${tc};
            padding:11px 18px;border-radius:8px;
            font-size:13px;font-weight:500;
            box-shadow:0 4px 14px rgba(0,0,0,.15);
            max-width:300px;
        ">${msg}</div>`);
        setTimeout(() => {
            $("#" + id).fadeOut(300, function () {
                $(this).remove();
            });
        }, 3500);
    };

    /* ---- Bulk checkbox: select all ---- */
    $(document).on("change", "#check-all", function () {
        $(".row-check").prop("checked", $(this).is(":checked"));
        toggleBulkActions();
    });

    $(document).on("change", ".row-check", function () {
        const total = $(".row-check").length;
        const checked = $(".row-check:checked").length;
        $("#check-all").prop("indeterminate", checked > 0 && checked < total);
        $("#check-all").prop("checked", checked === total);
        toggleBulkActions();
    });

    function toggleBulkActions() {
        const any = $(".row-check:checked").length > 0;
        $(".bulk-action-bar").toggleClass("d-none", !any);
    }

    /* ---- Table search filter (client-side) ---- */
    $(document).on("input", ".js-table-search", function () {
        const q = $(this).val().toLowerCase();
        const tbl = $($(this).data("table") || ".adm-table");
        tbl.find("tbody tr").each(function () {
            $(this).toggle($(this).text().toLowerCase().includes(q));
        });
    });

    /* ---- Order status update ---- */
    $(document).on("change", "#order-status-select", function () {
        const orderId = $(this).data("order-id");
        const status = $(this).val();
        $.post(
            "/admin/orders/" + orderId + "/status",
            { status },
            function (res) {
                showAdminToast(res.message || "Status updated.", "success");
                if (res.badge_html)
                    $("#order-status-badge").html(res.badge_html);
            },
        );
    });

    /* ---- Keep current submenu open on page load ---- */
    $(".sidebar-submenu").each(function () {
        if ($(this).find("a.active").length) {
            $(this).addClass("open").show();
            $(this).prev(".sidebar-link").addClass("open");
        }
    });
});
