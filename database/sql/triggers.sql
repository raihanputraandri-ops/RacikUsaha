-- Jalankan setelah php artisan migrate pada MySQL.
DELIMITER //
CREATE TRIGGER trg_recipe_ingredients_insert AFTER INSERT ON recipe_ingredients FOR EACH ROW
BEGIN
 UPDATE recipes SET estimated_total_cost=(SELECT COALESCE(SUM(subtotal_cost),0) FROM recipe_ingredients WHERE recipe_id=NEW.recipe_id),
 estimated_cost_per_portion=(SELECT COALESCE(SUM(subtotal_cost),0)/GREATEST(portion,1) FROM recipe_ingredients WHERE recipe_id=NEW.recipe_id)
 WHERE id=NEW.recipe_id;
END//
CREATE TRIGGER trg_recipe_ingredients_update AFTER UPDATE ON recipe_ingredients FOR EACH ROW
BEGIN
 UPDATE recipes SET estimated_total_cost=(SELECT COALESCE(SUM(subtotal_cost),0) FROM recipe_ingredients WHERE recipe_id=NEW.recipe_id),
 estimated_cost_per_portion=(SELECT COALESCE(SUM(subtotal_cost),0)/GREATEST(portion,1) FROM recipe_ingredients WHERE recipe_id=NEW.recipe_id)
 WHERE id=NEW.recipe_id;
END//
CREATE TRIGGER trg_recipe_ingredients_delete AFTER DELETE ON recipe_ingredients FOR EACH ROW
BEGIN
 UPDATE recipes SET estimated_total_cost=(SELECT COALESCE(SUM(subtotal_cost),0) FROM recipe_ingredients WHERE recipe_id=OLD.recipe_id),
 estimated_cost_per_portion=(SELECT COALESCE(SUM(subtotal_cost),0)/GREATEST(portion,1) FROM recipe_ingredients WHERE recipe_id=OLD.recipe_id)
 WHERE id=OLD.recipe_id;
END//
DELIMITER ;
