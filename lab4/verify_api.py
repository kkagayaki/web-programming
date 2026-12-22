import json
import urllib.error
import urllib.request

base = "http://localhost:8184"
results = []

def call(method, path, payload=None, expected=200):
    body = None if payload is None else json.dumps(payload, ensure_ascii=False).encode()
    headers = {"Accept": "application/json"}
    if body is not None:
        headers["Content-Type"] = "application/json"
    request = urllib.request.Request(base + path, data=body, headers=headers, method=method)
    try:
        response = urllib.request.urlopen(request, timeout=30)
    except urllib.error.HTTPError as error:
        response = error
    raw = response.read()
    data = json.loads(raw) if raw else None
    results.append([method, path, response.status, response.headers.get("Content-Type"), data])
    assert response.status == expected, (method, path, response.status, data)
    return data

category_id = None
product_id = None
try:
    assert len(call("GET", "/api/categories")["data"]) == 3
    assert len(call("GET", "/api/products")["data"]) == 12
    category = call("POST", "/api/categories", {"name": "Тестова категорія", "slug": "test-lab4"}, 201)["data"]
    category_id = category["id"]
    assert call("GET", f"/api/categories/{category_id}")["data"]["slug"] == "test-lab4"
    product = call("POST", "/api/products", {
        "category_id": category_id, "slug": "test-lab4-car", "title": "Тестовий автомобіль",
        "operation": "Оренда", "price": "1800.00", "currency": "₴/доба",
        "short_description": "Тестовий автомобіль", "description": "Перевірка лабораторної роботи.",
        "image": "images/catalog-atlas.png", "contact_name": "Тестовий орендодавець",
        "contact_phone": "+380 00 000 00 00", "contact_email": "example@example.org",
        "status": "Активне", "published_at": "2026-11-30",
        "attributes": {"Коробка передач": "Автоматична", "Кількість місць": 5},
    }, 201)["data"]
    product_id = product["id"]
    assert product["price"] == "1800.00" and product["category"] == "Тестова категорія"
    assert call("GET", f"/api/products/{product_id}")["data"]["slug"] == "test-lab4-car"
    assert call("PATCH", f"/api/products/{product_id}", {"price": "2300.50"})["data"]["price"] == "2300.50"
    assert "price" in call("PATCH", f"/api/products/{product_id}", {"price": -5}, 422)["errors"]
    assert call("GET", "/api/products/999999", expected=404)["message"]
    assert call("DELETE", f"/api/categories/{category_id}", expected=409)["message"]
    assert call("DELETE", f"/api/products/{product_id}", expected=204) is None
    product_id = None
    assert call("DELETE", f"/api/categories/{category_id}", expected=204) is None
    category_id = None
    assert len(call("GET", "/api/products")["data"]) == 12
    assert len(call("GET", "/api/categories")["data"]) == 3
    assert "АвтоДоба" in urllib.request.urlopen(base + "/catalog", timeout=30).read().decode()
finally:
    if product_id:
        call("DELETE", f"/api/products/{product_id}", expected=204)
    if category_id:
        call("DELETE", f"/api/categories/{category_id}", expected=204)
with open("lab4-results.json", "w", encoding="utf-8") as output:
    json.dump(results, output, ensure_ascii=False, indent=2)
print("Passed", len(results), "API requests and HTML catalogue check")
