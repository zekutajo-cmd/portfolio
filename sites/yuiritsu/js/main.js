/* ============================================================
   結律税理士事務所（YUIRITSU） 共通スクリプト
   - ハンバーガーメニュー
   - FAQアコーディオン
   - スクロールフェードイン
   - お問い合わせフォーム完了表示（ダミー送信）
   ============================================================ */

document.addEventListener("DOMContentLoaded", function () {
  /* ---------- ハンバーガーメニュー ---------- */
  var burger = document.querySelector(".burger");
  var nav = document.querySelector(".nav");

  if (burger && nav) {
    burger.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      burger.classList.toggle("is-open", open);
      burger.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.style.overflow = open ? "hidden" : "";
    });

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        nav.classList.remove("is-open");
        burger.classList.remove("is-open");
        burger.setAttribute("aria-expanded", "false");
        document.body.style.overflow = "";
      });
    });
  }

  /* ---------- FAQアコーディオン ---------- */
  var faqItems = document.querySelectorAll(".faq-item");

  faqItems.forEach(function (item) {
    var btn = item.querySelector(".faq-item__q");
    var panel = item.querySelector(".faq-item__a");
    if (!btn || !panel) return;

    btn.addEventListener("click", function () {
      var isOpen = item.classList.contains("is-open");

      /* 他の項目は閉じる */
      faqItems.forEach(function (other) {
        other.classList.remove("is-open");
        var otherPanel = other.querySelector(".faq-item__a");
        var otherBtn = other.querySelector(".faq-item__q");
        if (otherPanel) otherPanel.style.maxHeight = null;
        if (otherBtn) otherBtn.setAttribute("aria-expanded", "false");
      });

      if (!isOpen) {
        item.classList.add("is-open");
        panel.style.maxHeight = panel.scrollHeight + "px";
        btn.setAttribute("aria-expanded", "true");
      }
    });
  });

  /* ---------- スクロールフェードイン ---------- */
  var targets = document.querySelectorAll(".fade-in");

  if ("IntersectionObserver" in window && targets.length) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    targets.forEach(function (el) {
      observer.observe(el);
    });
  } else {
    targets.forEach(function (el) {
      el.classList.add("is-visible");
    });
  }

  /* ---------- お問い合わせフォーム（ダミー送信） ---------- */
  var form = document.getElementById("contactForm");

  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      /* 必須チェックはブラウザ標準に任せ、ここでは完了表示へ切り替える */
      var fields = document.getElementById("formFields");
      var done = document.getElementById("formDone");
      if (fields) fields.style.display = "none";
      if (done) {
        done.classList.add("is-show");
        done.scrollIntoView({ behavior: "smooth", block: "center" });
      }
    });
  }
});
