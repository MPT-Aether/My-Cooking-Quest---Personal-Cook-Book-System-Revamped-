/**
 * My Cooking Quest - Java OOP practice implementation.
 *
 * Demonstrates the nine concepts from the uploaded IT1908 handouts.
 * Run from the backend folder:
 *     javac *.java
 *     java Main
 *
 * These classes demonstrate website-related logic in Java. They are not
 * a Java server and are not called by the PHP/JavaScript browser pages.
 */
public class Main {
    public static void main(String[] args) {
        // Lesson 4 - Constructor creates and initializes an object.
        Recipe recipe = new Recipe(
                "chicken-adobo",
                "Chicken Adobo",
                "A Filipino chicken dish braised in vinegar and soy sauce."
        );
        recipe.addIngredient("Chicken");
        recipe.addIngredient("Soy sauce");
        recipe.addIngredient("Vinegar");
        recipe.addStep("Combine the chicken, soy sauce, and vinegar.");
        recipe.addStep("Simmer until the chicken is tender.");
        recipe.addStep("Reduce the sauce and serve with rice.");

        CookingFeature recipeFeature = new CookingFeature();
        recipeFeature.addRecipe(recipe);

        // Lesson 3 - Method overloading: both calls have the same name,
        // but accept different parameter lists.
        RecipeManager.addRecipe("Vegetable Stir Fry", "A quick vegetable dish.");
        Recipe foundByName = RecipeManager.searchRecipe("adobo");
        Recipe foundByPosition = RecipeManager.searchRecipe(0);

        System.out.println("\nSearch by name: " + foundByName);
        System.out.println("Search by position: " + foundByPosition);

        // Lesson 8 - Interface reference can refer to an implementing class.
        RecipeActions actions = recipeFeature;
        actions.addToList(recipe);
        actions.addToFavorites(recipe);
        actions.startCooking(recipe);

        // Lesson 9 - Polymorphism: both objects are Feature references.
        // The overridden cookingProcedure() runs according to the real object.
        Feature[] features = {
            recipeFeature,
            new CookingGuideFeature()
        };

        System.out.println("\n--- Polymorphism demonstration ---");
        for (Feature feature : features) {
            System.out.println("\nFeature: " + feature.getFeatureName());
            feature.cookingProcedure(recipe);
        }

        // Lesson 2 - Static fields/methods share data across all instances.
        System.out.println("\nRecipes stored in this Java demo: "
                + RecipeManager.getRecipeCount());
        System.out.println("Feature objects created: "
                + Feature.getFeatureCount());
    }
}
