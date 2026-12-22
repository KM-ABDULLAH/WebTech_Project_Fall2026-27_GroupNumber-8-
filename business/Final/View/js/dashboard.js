
var orders = [];

function loadOrders() {
  var xhr = new XMLHttpRequest();
  xhr.open("GET", "index.php?page=orders");
  xhr.onload = function () {
    orders = JSON.parse(xhr.responseText);
    render();
  };
  xhr.send();
}

function safe(text) {
  var div = document.createElement("div");
  div.textContent = text;
  return div.innerHTML;
}

function showPage(name) {
  var pages = document.querySelectorAll(".page");
  for (var i = 0; i < pages.length; i++) {
    pages[i].classList.remove("show");
  }
  document.getElementById(name).classList.add("show");
}

function makeTable(list) {
  if (list.length === 0) {
    return "<p>No orders found.</p>";
  }
  var html = "<table><tr><th>ID</th><th>Receiver</th><th>Parcel</th><th>Date</th><th>Charge</th><th>Status</th></tr>";
  for (var i = 0; i < list.length; i++) {
    var o = list[i];
    html += "<tr><td>" + o.id + "</td><td>" + safe(o.receiver) + "</td><td>" + safe(o.item) +
            "</td><td>" + o.date + "</td><td>৳ " + o.price + "</td><td>" + o.status + "</td></tr>";
  }
  html += "</table>";
  return html;
}

function getOngoing() {
  var result = [];
  for (var i = 0; i < orders.length; i++) {
    if (orders[i].status !== "Delivered" && orders[i].status !== "Cancelled") {
      result.push(orders[i]);
    }
  }
  return result;
}

function countStatus(status) {
  var count = 0;
  for (var i = 0; i < orders.length; i++) {
    if (orders[i].status === status) {
      count++;
    }
  }
  return count;
}

function showHistory() {
  var text = document.getElementById("search").value.toLowerCase();
  var result = [];
  for (var i = 0; i < orders.length; i++) {
    var o = orders[i];
    if ((o.id + " " + o.receiver).toLowerCase().includes(text)) {
      result.push(o);
    }
  }
  document.getElementById("historyTable").innerHTML = makeTable(result);
}

function render() {
  document.getElementById("statOngoing").textContent = getOngoing().length;
  document.getElementById("statDelivered").textContent = countStatus("Delivered");
  document.getElementById("statPending").textContent = countStatus("Pending");
  document.getElementById("recentTable").innerHTML = makeTable(orders.slice(0, 3));
  document.getElementById("ongoingTable").innerHTML = makeTable(getOngoing());
  showHistory();
}


function updatePrice() {
  var base = Number(document.getElementById("service").value);
  var kg = Number(document.getElementById("weight").value);
  var total = base + (kg - 1) * 20;
  document.getElementById("price").textContent = "৳ " + total;
  return total;
}

document.getElementById("search").addEventListener("input", showHistory);
document.getElementById("service").addEventListener("change", updatePrice);
document.getElementById("weight").addEventListener("input", updatePrice);


// here I used ajax 
document.getElementById("requestForm").addEventListener("submit", function (event) {
  event.preventDefault();
  var form = this;
  var ids = { name: "rName", phone: "rPhone", address: "rAddress", item: "item", weight: "weight", service: "service" };
  var data = new URLSearchParams();
  for (var key in ids) {
    data.append(key, document.getElementById(ids[key]).value);
  }

  var xhr = new XMLHttpRequest();
  xhr.open("POST", "index.php?page=add_order");
  xhr.onload = function () {
    var msg = document.getElementById("successMsg");
    msg.textContent = xhr.responseText;
    msg.style.display = "block";
    if (xhr.responseText === "Request sent!") {
      form.reset();
      updatePrice();
      loadOrders();
    }
  };
  xhr.send(data);
});

loadOrders();
