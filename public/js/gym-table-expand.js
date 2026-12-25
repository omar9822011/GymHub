(function () {
  "use strict";

  var MORE_TEXT = "عرض المزيد";
  var LESS_TEXT = "إخفاء";

  function enhanceTables() {
    var tables = document.querySelectorAll("table");

    tables.forEach(function (table) {
      if (table.getAttribute("data-gym-expand-ready") === "1") return;

      var thead = table.querySelector("thead");
      var tbody = table.querySelector("tbody");
      if (!thead || !tbody) return;

      var headerRow = thead.querySelector("tr");
      if (!headerRow) return;

      var headers = Array.prototype.slice.call(headerRow.children);
      if (headers.length <= 3) return;

      var wrapper = table.parentElement;
      if (wrapper && !wrapper.classList.contains("gym-expand-table-wrap")) {
        wrapper.classList.add("gym-expand-table-wrap");
      }

      var visibleCount = Math.min(3, headers.length);
      var hiddenIndices = [];
      for (var i = visibleCount; i < headers.length; i++) {
        hiddenIndices.push(i);
        headers[i].classList.add("gym-col-hide");
      }

      var expandTh = document.createElement("th");
      expandTh.className = "gym-expand-col";
      expandTh.textContent = "المزيد";
      headerRow.appendChild(expandTh);

      var dataRows = Array.prototype.slice.call(tbody.querySelectorAll("tr")).filter(function (tr) {
        return !tr.classList.contains("gym-extra-row");
      });

      dataRows.forEach(function (tr) {
        var cells = Array.prototype.slice.call(tr.children);
        if (cells.length < headers.length) return;

        hiddenIndices.forEach(function (idx) {
          if (cells[idx]) {
            cells[idx].classList.add("gym-col-hide");
          }
        });

        var actionTd = document.createElement("td");
        actionTd.className = "gym-expand-col";

        var btn = document.createElement("button");
        btn.type = "button";
        btn.className = "gym-expand-btn";
        btn.setAttribute("aria-expanded", "false");
        btn.textContent = MORE_TEXT;

        var detailTr = document.createElement("tr");
        detailTr.className = "gym-extra-row";

        var detailTd = document.createElement("td");
        detailTd.colSpan = visibleCount + 1;

        var box = document.createElement("div");
        box.className = "gym-extra-box";

        hiddenIndices.forEach(function (idx) {
          var labelText = (headers[idx] ? headers[idx].textContent : "").trim() || ("حقل " + (idx + 1));
          var valHtml = cells[idx] ? cells[idx].innerHTML.trim() : "-";

          var item = document.createElement("div");
          item.className = "gym-extra-item";

          var lbl = document.createElement("span");
          lbl.className = "gym-extra-label";
          lbl.textContent = labelText + ":";

          var val = document.createElement("span");
          val.className = "gym-extra-value";
          val.innerHTML = valHtml || "-";

          item.appendChild(lbl);
          item.appendChild(val);
          box.appendChild(item);
        });

        detailTd.appendChild(box);
        detailTr.appendChild(detailTd);

        btn.addEventListener("click", function () {
          var isOpen = detailTr.classList.toggle("is-open");
          btn.setAttribute("aria-expanded", isOpen ? "true" : "false");
          btn.textContent = isOpen ? LESS_TEXT : MORE_TEXT;
        });

        actionTd.appendChild(btn);
        tr.appendChild(actionTd);
        tr.parentNode.insertBefore(detailTr, tr.nextSibling);
      });

      table.setAttribute("data-gym-expand-ready", "1");
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", enhanceTables, { once: true });
  } else {
    enhanceTables();
  }
})();