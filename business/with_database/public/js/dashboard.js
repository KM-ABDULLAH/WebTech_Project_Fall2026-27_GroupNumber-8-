var orders = [
  { id: "PN-104", receiver: "Harry Porter", item: "Joss-Fit Boxer", date: "2026-11-16", status: "On the way", price: 80 },
  { id: "PN-103", receiver: "Ranbir Kapoor", item: "Animal-Edition Boxer", date: "2026-11-15", status: "Picked up", price: 160 },
  { id: "PN-102", receiver: "Peter Parker", item: "Vegitable-Edition Boxer", date: "2026-11-14", status: "Pending", price: 80 },
  { id: "PN-101", receiver: "Sundar Pichai", item: "Fruit-Edition ", date: "2026-11-09", status: "Delivered", price: 140 },
  { id: "PN-100", receiver: "Jensen Huang", item: "Open-Air Boxer", date: "2026-10-28", status: "Cancelled", price: 100 }
];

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
    html += "<tr><td>" + o.id + "</td><td>" + o.receiver + "</td><td>" + o.item +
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


document.getElementById("requestForm").addEventListener("submit", function (event) {
  event.preventDefault();

  var newId = "PN-" + (100 + orders.length);
  var newOrder = {
    id: newId,
    receiver: document.getElementById("rName").value,
    item: document.getElementById("item").value,
    date: new Date().toISOString().slice(0, 10),
    status: "Pending",
    price: updatePrice()
  };
  orders.unshift(newOrder);

  render();

  var msg = document.getElementById("successMsg");
  msg.textContent = "Request sent! Order " + newId + " is waiting for a rider.";
  msg.style.display = "block";
  this.reset();
  updatePrice();
});

render();
