import java.util.LinkedHashSet;
import java.util.Set;

/**
 * Lesson 6 - Inheritance: CookingFeature extends Feature.
 * Lesson 8 - Implements the RecipeActions interface.
 */
public class CookingFeature extends Feature implements RecipeActions {
    private final Set<String> savedRecipes = new LinkedHashSet<String>();
    private final Set<String> favoriteRecipes = new LinkedHashSet<String>();

    public CookingFeature() {
        super("Recipe Management");
    }

    public CookingFeature(String featureName) {
        super(featureName);
    }

    @Override
    public void addRecipe(Recipe recipe) {
        if (RecipeManager.addRecipe(recipe)) {
            System.out.println("Added recipe: " + recipe.getName());
        } else {
            System.out.println("Recipe was not added (it may already exist).");
        }
    }

    @Override
    public void removeRecipe(String recipeSlug) {
        if (RecipeManager.removeRecipe(recipeSlug)) {
            System.out.println("Removed recipe: " + recipeSlug);
        } else {
            System.out.println("Recipe not found: " + recipeSlug);
        }
    }

    @Override
    public void cookingProcedure(Recipe recipe) {
        if (recipe == null) {
            System.out.println("Select a recipe first.");
            return;
        }
        System.out.println("Recipe selected: " + recipe.getName());
        System.out.println("Open the cooking guide to follow the steps.");
    }

    @Override
    public void addToList(Recipe recipe) {
        if (recipe != null && savedRecipes.add(recipe.getSlug())) {
            System.out.println(recipe.getName() + " added to My List.");
        }
    }

    @Override
    public void addToFavorites(Recipe recipe) {
        if (recipe != null && favoriteRecipes.add(recipe.getSlug())) {
            System.out.println(recipe.getName() + " added to Favorites.");
        }
    }

    @Override
    public void startCooking(Recipe recipe) {
        cookingProcedure(recipe);
    }

    public boolean isInSavedList(String slug) {
        return savedRecipes.contains(slug);
    }

    public boolean isFavorite(String slug) {
        return favoriteRecipes.contains(slug);
    }
}
