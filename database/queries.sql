-- 1. Все активные пользователи
CREATE VIEW active_users AS
SELECT user_id, login, email, first_name, last_name, phone 
FROM users 
WHERE is_active = TRUE;

-- 2. Заказы с информацией о пользователях
CREATE VIEW orders_with_users AS
SELECT o.order_id, u.first_name, u.last_name, o.total_price, o.order_date
FROM orders o
JOIN users u ON o.user_id = u.user_id;

-- 3. Статистика по услугам
CREATE VIEW service_statistics AS
SELECT s.service_name, COUNT(oi.item_id) as orders_count, SUM(oi.price) as total_revenue
FROM services s
LEFT JOIN order_items oi ON s.service_id = oi.service_id
GROUP BY s.service_id;

-- 4. Последние статусы заказов
CREATE VIEW latest_order_statuses AS
SELECT os.order_id, os.status, os.status_date, o.total_price
FROM order_statuses os
INNER JOIN (
    SELECT order_id, MAX(status_date) as max_date
    FROM order_statuses
    GROUP BY order_id
) latest ON os.order_id = latest.order_id AND os.status_date = latest.max_date
JOIN orders o ON os.order_id = o.order_id;

-- 5. Пользователи с их адресами
CREATE VIEW users_with_addresses AS
SELECT u.user_id, u.first_name, u.last_name, a.city, a.street, a.house_number
FROM users u
LEFT JOIN addresses a ON u.user_id = a.user_id AND a.is_primary = TRUE;

-- 6. Ежемесячная статистика заказов
CREATE VIEW monthly_order_stats AS
SELECT 
    YEAR(order_date) as year,
    MONTH(order_date) as month,
    COUNT(*) as orders_count,
    SUM(total_price) as total_revenue
FROM orders
GROUP BY YEAR(order_date), MONTH(order_date);

-- 7. Открытые тикеты поддержки
CREATE VIEW open_support_tickets AS
SELECT t.ticket_id, u.first_name, u.last_name, t.subject, t.created_at
FROM support_tickets t
JOIN users u ON t.user_id = u.user_id
WHERE t.status IN ('open', 'in_progress');

-- 8. Самые популярные услуги
CREATE VIEW popular_services AS
SELECT s.service_name, COUNT(oi.item_id) as usage_count
FROM services s
JOIN order_items oi ON s.service_id = oi.service_id
GROUP BY s.service_id
ORDER BY usage_count DESC;

-- 9. Заказы по городам отправления
CREATE VIEW orders_by_departure_city AS
SELECT d.city, COUNT(o.order_id) as orders_count
FROM orders o
JOIN departments d ON o.from_department_id = d.department_id
GROUP BY d.city;

-- 10. Детальная информация о заказах
CREATE VIEW order_details AS
SELECT 
    o.order_id,
    u.first_name,
    u.last_name,
    fd.city as from_city,
    td.city as to_city,
    o.total_weight,
    o.total_price,
    os.status
FROM orders o
JOIN users u ON o.user_id = u.user_id
JOIN departments fd ON o.from_department_id = fd.department_id
JOIN departments td ON o.to_department_id = td.department_id
JOIN (
    SELECT order_id, status
    FROM order_statuses
    WHERE (order_id, status_date) IN (
        SELECT order_id, MAX(status_date)
        FROM order_statuses
        GROUP BY order_id
    )
) os ON o.order_id = os.order_id;