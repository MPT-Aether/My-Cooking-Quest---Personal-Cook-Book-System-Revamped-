/**
 * Lesson 6 - Inheritance and Lesson 9 - Polymorphism.
 * Overrides cookingProcedure() to show the recipe's individual steps.
 */
public class CookingGuideFeature extends CookingFeature {
    public CookingGuideFeature() {
        super("Step-by-Step Cooking Guide");
    }

    public CookingGuideFeature(String featureName) {
        super(featureName);
    }

    @Override
    public void cookingProcedure(Recipe recipe) {
        if (recipe == null) {
            System.out.println("No recipe was selected.");
            return;
        }

        System.out.println("\nCooking guide: " + recipe.getName());
        if (recipe.getSteps().isEmpty()) {
            System.out.println("No instructions have been added yet.");
            return;
        }

        for (int i = 0; i < recipe.getSteps().size(); i++) {
            System.out.println("Step " + (i + 1) + ": " + recipe.getSteps().get(i));
        }
    }
}
