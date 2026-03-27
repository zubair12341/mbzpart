// MB Parts Store — Frontend JS
import "bootstrap";
import $ from "jquery";
window.$ = window.jQuery = $;

$(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    setTimeout(() => {
        $(".alert-dismissible").fadeOut(400);
    }, 4500);

    /* ---- Vehicle cascade ---- */
    $(document).on("change", "#sel-year", function () {
        const year = $(this).val();
        $("#sel-make,#sel-model")
            .html('<option value="">Loading...</option>')
            .prop("disabled", true);
        if (!year) {
            $("#sel-make")
                .html('<option value="">— Select Make —</option>')
                .prop("disabled", true);
            $("#sel-model")
                .html('<option value="">— Select Model —</option>')
                .prop("disabled", true);
            return;
        }
        $.get("/api/vehicles/makes", { year }, function (data) {
            let o = '<option value="">— Select Make —</option>';
            data.forEach(
                (m) => (o += `<option value="${m.id}">${m.name}</option>`),
            );
            $("#sel-make").html(o).prop("disabled", false);
            $("#sel-model")
                .html('<option value="">— Select Model —</option>')
                .prop("disabled", true);
        });
    });

    $(document).on("change", "#sel-make", function () {
        const year = $("#sel-year").val(),
            make = $(this).val();
        $("#sel-model")
            .html('<option value="">Loading...</option>')
            .prop("disabled", true);
        if (!make) {
            $("#sel-model")
                .html('<option value="">— Select Model —</option>')
                .prop("disabled", true);
            return;
        }
        $.get("/api/vehicles/models", { year, make_id: make }, function (data) {
            let o = '<option value="">— Select Model —</option>';
            data.forEach(
                (m) => (o += `<option value="${m.id}">${m.name}</option>`),
            );
            $("#sel-model").html(o).prop("disabled", false);
        });
    });

    $(document).on("submit", "#form-vehicle-select", function (e) {
        e.preventDefault();
        const model = $("#sel-model").val();
        if (!model) {
            showToast("Please select Year, Make and Model.", "warning");
            return;
        }
        const btn = $(this).find("button[type=submit]");
        btn.prop("disabled", true).html(
            '<span class="spinner-border spinner-border-sm me-2"></span>Loading...',
        );
        $.post("/vehicle/select", { vehicle_model_id: model }, function (res) {
            if (res.success) {
                showToast("Vehicle set: " + res.vehicle, "success");
                setTimeout(() => location.reload(), 700);
            }
        }).fail(() => {
            btn.prop("disabled", false).html(
                '<i class="fa fa-search me-2"></i>Find My Parts',
            );
            showToast("Error setting vehicle.", "danger");
        });
    });

    $(document).on("click", ".js-clear-vehicle", function (e) {
        e.preventDefault();
        $.post("/vehicle/clear", {}, function () {
            location.reload();
        });
    });

    /* ---- Live search suggestions ---- */
    let searchTimer;
    $(document).on("input", "#global-search", function () {
        clearTimeout(searchTimer);
        const q = $(this).val().trim();
        if (q.length < 2) {
            $("#search-suggestions").hide().empty();
            return;
        }
        searchTimer = setTimeout(() => {
            $.get("/search/suggestions", { q }, function (data) {
                if (!data.length) {
                    $("#search-suggestions").hide().empty();
                    return;
                }
                let html = "";
                data.forEach((item) => {
                    html += `<div class="search-suggestion-item" data-url="${item.url}">
                        <img src="${item.image}" alt="" onerror="this.src='/images/part-placeholder.png'" style="width:36px;height:36px;object-fit:contain;border-radius:4px;">
                        <div style="flex:1;min-width:0;">
                            <div class="sug-name">${item.name}</div>
                            <div class="sug-num">${item.part_number}</div>
                        </div>
                        <div style="font-weight:700;color:var(--primary);font-size:13px;white-space:nowrap;">${item.price}</div>
                    </div>`;
                });
                const qv = $("#global-search").val().trim();
                html += `<a href="/search?q=${encodeURIComponent(qv)}" style="display:block;padding:10px 14px;text-align:center;font-size:12px;color:var(--accent);font-weight:600;border-top:1px solid var(--border);text-decoration:none;">View all results for "${qv}" →</a>`;
                $("#search-suggestions").html(html).show();
            });
        }, 280);
    });

    $(document).on("click", ".search-suggestion-item", function () {
        window.location = $(this).data("url");
    });
    $(document).on("click", function (e) {
        if (!$(e.target).closest(".navbar-search").length)
            $("#search-suggestions").hide();
    });
    $(document).on("keydown", "#global-search", function (e) {
        const items = $("#search-suggestions .search-suggestion-item");
        const active = $(".search-suggestion-item.keyboard-focus");
        if (e.key === "ArrowDown") {
            e.preventDefault();
            if (!active.length) items.first().addClass("keyboard-focus");
            else {
                active.removeClass("keyboard-focus");
                active.next().addClass("keyboard-focus");
            }
        } else if (e.key === "ArrowUp") {
            e.preventDefault();
            if (active.length) {
                active.removeClass("keyboard-focus");
                active.prev().addClass("keyboard-focus");
            }
        } else if (e.key === "Enter" && active.length) {
            e.preventDefault();
            window.location = active.data("url");
        } else if (e.key === "Escape") $("#search-suggestions").hide();
    });

    /* ---- Add to Cart ---- */
    $(document).on("click", ".btn-add-cart", function (e) {
        e.preventDefault();
        const btn = $(this),
            partId = btn.data("part-id"),
            qty = parseInt($("#part-qty").val()) || 1;
        btn.prop("disabled", true).html(
            '<span class="spinner-border spinner-border-sm me-1"></span>Adding...',
        );
        $.post("/cart/add", { part_id: partId, quantity: qty }, function (res) {
            if (res.success) {
                btn.html('<i class="fa fa-check me-1"></i>Added!');
                updateCartBadge(res.cart_count);
                showToast(res.message || "Added to cart!", "success");
                setTimeout(() => {
                    btn.prop("disabled", false).html(
                        '<i class="fa fa-cart-plus me-1"></i>Add to Cart',
                    );
                }, 2000);
            } else {
                btn.prop("disabled", false).html(
                    '<i class="fa fa-cart-plus me-1"></i>Add to Cart',
                );
                showToast(res.message || "Error.", "danger");
            }
        }).fail(() => {
            btn.prop("disabled", false).html(
                '<i class="fa fa-cart-plus me-1"></i>Add to Cart',
            );
            showToast("Error adding to cart.", "danger");
        });
    });

    /* ---- Cart update/remove ---- */
    $(document).on("change", ".cart-qty-input", function () {
        const row = $(this).closest("[data-item-id]"),
            qty = parseInt($(this).val());
        if (qty < 1) {
            $(this).val(1);
            return;
        }
        $.post(
            "/cart/update",
            { item_id: row.data("item-id"), quantity: qty },
            function (res) {
                if (res.success) {
                    row.find(".cart-item-subtotal").text("$" + res.subtotal);
                    $(".cart-total-price").text("$" + res.total);
                    updateCartBadge(res.cart_count);
                }
            },
        );
    });

    $(document).on("click", ".btn-cart-remove", function (e) {
        e.preventDefault();
        const row = $(this).closest("[data-item-id]");
        $.post(
            "/cart/remove",
            { item_id: row.data("item-id") },
            function (res) {
                if (res.success) {
                    row.fadeOut(250, function () {
                        $(this).remove();
                    });
                    $(".cart-total-price").text("$" + res.total);
                    updateCartBadge(res.cart_count);
                    if (res.cart_count === 0)
                        setTimeout(() => location.reload(), 300);
                }
            },
        );
    });

    $(document).on("click", "#btn-apply-coupon", function () {
        const code = $("#coupon-input").val().trim();
        if (!code) return;
        $(this).prop("disabled", true).text("Applying...");
        $.post("/cart/coupon", { code }, function (res) {
            $("#btn-apply-coupon").prop("disabled", false).text("Apply");
            if (res.success) {
                showToast("Coupon applied: " + res.discount, "success");
                location.reload();
            } else showToast(res.message || "Invalid coupon.", "danger");
        });
    });

    /* ---- Wishlist ---- */
    $(document).on("click", ".btn-wishlist", function (e) {
        e.preventDefault();
        e.stopPropagation();
        const btn = $(this),
            partId = btn.data("part-id");
        $.post("/wishlist/toggle", { part_id: partId }, function (res) {
            btn.toggleClass("active", res.added);
            btn.find("i")
                .toggleClass("far", !res.added)
                .toggleClass("fas", res.added);
            btn.css("color", res.added ? "#dc2626" : "#94a3b8");
            showToast(
                res.added ? "Added to wishlist." : "Removed from wishlist.",
                res.added ? "success" : "info",
            );
        }).fail((xhr) => {
            if (xhr.status === 401) {
                showToast("Please log in to use the wishlist.", "warning");
                setTimeout(() => (window.location = "/login"), 1500);
            }
        });
    });

    /* ---- Qty stepper ---- */
    $(document).on("click", ".qty-up", function () {
        const inp = $("#part-qty"),
            max = parseInt(inp.attr("max")) || 99,
            val = parseInt(inp.val()) || 1;
        if (val < max) inp.val(val + 1);
    });
    $(document).on("click", ".qty-down", function () {
        const val = parseInt($("#part-qty").val()) || 1;
        if (val > 1) $("#part-qty").val(val - 1);
    });

    /* ---- Image gallery ---- */
    $(document).on("click", ".thumb-img", function () {
        const full = $(this).data("full"),
            mainImg = $("#main-product-image");
        mainImg.css("opacity", "0");
        setTimeout(() => {
            mainImg.attr("src", full).css("opacity", "1");
        }, 150);
        $(".thumb-img")
            .css("border-color", "var(--border)")
            .removeClass("active");
        $(this).addClass("active").css("border-color", "var(--accent)");
    });

    /* ---- Toast ---- */
    window.showToast = function (msg, type = "success") {
        const id = "toast_" + Date.now();
        const s = {
            success: { bg: "#dcfce7", c: "#15803d", i: "fa-check-circle" },
            danger: { bg: "#fee2e2", c: "#b91c1c", i: "fa-times-circle" },
            warning: {
                bg: "#fef9c3",
                c: "#a16207",
                i: "fa-exclamation-triangle",
            },
            info: { bg: "#dbeafe", c: "#1d4ed8", i: "fa-info-circle" },
        }[type] || { bg: "#f1f5f9", c: "#374151", i: "fa-info" };
        $("body").append(
            `<div id="${id}" style="position:fixed;bottom:24px;right:24px;z-index:9999;background:${s.bg};color:${s.c};padding:12px 18px;border-radius:10px;font-size:14px;font-weight:500;box-shadow:0 4px 20px rgba(0,0,0,.15);max-width:320px;display:flex;align-items:center;gap:10px;animation:toastIn .25s ease;"><i class="fa ${s.i}"></i><span>${msg}</span></div>`,
        );
        setTimeout(() => {
            $("#" + id)
                .css("opacity", "0")
                .css("transform", "translateY(8px)")
                .css("transition", ".3s");
            setTimeout(() => $("#" + id).remove(), 300);
        }, 3200);
    };

    window.updateCartBadge = function (count) {
        $(".cart-badge")
            .text(count)
            .toggle(count > 0);
    };
});

const style = document.createElement("style");
style.textContent =
    "@keyframes toastIn{from{transform:translateY(20px);opacity:0}to{transform:translateY(0);opacity:1}}.search-suggestion-item.keyboard-focus{background:var(--bg-light)!important}";
document.head.appendChild(style);
