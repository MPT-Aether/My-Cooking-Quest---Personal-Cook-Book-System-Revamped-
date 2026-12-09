/**
 * Lesson 8 - Interfaces.
 * These are the actions a recipe feature promises to provide.
 */
public interface RecipeActions {
    void addToList(Recipe recipe);

    void addToFavorites(Recipe recipe);

    void startCooking(Recipe recipe);
}
