import java.util.ArrayList;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;

/**
 * Lesson 1 - Designing methods (access, return types, parameters, and bodies).
 * Lesson 2 - Static fields and methods: one shared recipe collection.
 * Lesson 3 - Method overloading: addRecipe and searchRecipe have
 *             different parameter lists.
 */
public class RecipeManager {
    private static final Map<String, Recipe> recipes =
            new LinkedHashMap<String, Recipe>();

    private RecipeManager() {
        // Utility class: callers use the static methods.
    }

    public static boolean addRecipe(Recipe recipe) {
        if (recipe == null || recipes.containsKey(recipe.getSlug())) {
            return false;
        }
        recipes.put(recipe.getSlug(), recipe);
        return true;
    }

    // Lesson 3 - Overloaded version that creates a Recipe from text values.
    public static boolean addRecipe(String name, String description) {
        return addRecipe(new Recipe(name, description));
    }

    // Lesson 3 - Overloaded version with an explicit slug.
    public static boolean addRecipe(String slug, String name, String description) {
        return addRecipe(new Recipe(slug, name, description));
    }

    public static Recipe searchRecipe(String keyword) {
        if (keyword == null) {
            return null;
        }
        String query = keyword.trim().toLowerCase();
        for (Recipe recipe : recipes.values()) {
            if (recipe.getName().toLowerCase().contains(query)
                    || recipe.getSlug().toLowerCase().contains(query)) {
                return recipe;
            }
        }
        return null;
    }

    // Lesson 3 - Same method name, different parameter type.
    public static Recipe searchRecipe(int position) {
        if (position < 0 || position >= recipes.size()) {
            return null;
        }
        return new ArrayList<Recipe>(recipes.values()).get(position);
    }

    public static boolean removeRecipe(String slug) {
        return slug != null && recipes.remove(slug) != null;
    }

    public static List<Recipe> getAllRecipes() {
        return new ArrayList<Recipe>(recipes.values());
    }

    public static int getRecipeCount() {
        return recipes.size();
    }

    public static void clearRecipes() {
        recipes.clear();
    }
}
