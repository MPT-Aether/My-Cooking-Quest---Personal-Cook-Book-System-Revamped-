/**
 * Lesson 7 - Abstract Classes
 * Base class for the website's recipe-related features.
 *
 * This is a standalone Java OOP demonstration. The PHP/JavaScript website
 * does not execute these classes directly.
 */
public abstract class Feature {
    private String featureName;
    private static int featureCount = 0;

    // Lesson 4 - Constructors: no-argument constructor.
    public Feature() {
        this("General Feature");
    }

    // Lesson 4 - Constructor overloading.
    public Feature(String featureName) {
        setFeatureName(featureName);
        featureCount++;
    }

    // Lesson 5 - Encapsulation: public getter and setter for private field.
    public String getFeatureName() {
        return featureName;
    }

    public void setFeatureName(String featureName) {
        if (featureName == null || featureName.trim().isEmpty()) {
            this.featureName = "Unnamed Feature";
        } else {
            this.featureName = featureName.trim();
        }
    }

    // Lesson 2 - Static method accesses a shared static field.
    public static int getFeatureCount() {
        return featureCount;
    }

    // Lesson 7 - Abstract methods must be implemented by concrete subclasses.
    public abstract void addRecipe(Recipe recipe);

    public abstract void removeRecipe(String recipeSlug);

    public abstract void cookingProcedure(Recipe recipe);
}
