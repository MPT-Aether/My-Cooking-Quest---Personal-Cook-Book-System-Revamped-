import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

/**
 * Lesson 4 - Constructors and constructor overloading.
 * Lesson 5 - Encapsulation using private fields, getters, and setters.
 */
public class Recipe {
    private String slug;
    private String name;
    private String description;
    private final List<String> ingredients;
    private final List<String> steps;

    public Recipe() {
        this("untitled-recipe", "Untitled Recipe", "");
    }

    public Recipe(String name) {
        this(createSlug(name), name, "");
    }

    public Recipe(String name, String description) {
        this(createSlug(name), name, description);
    }

    public Recipe(String slug, String name, String description) {
        this.slug = slug == null || slug.trim().isEmpty()
                ? "untitled-recipe" : slug.trim();
        setName(name);
        setDescription(description);
        this.ingredients = new ArrayList<String>();
        this.steps = new ArrayList<String>();
    }

    private static String createSlug(String value) {
        if (value == null || value.trim().isEmpty()) {
            return "untitled-recipe";
        }
        return value.trim().toLowerCase().replaceAll("[^a-z0-9]+", "-")
                .replaceAll("(^-|-$)", "");
    }

    public String getSlug() {
        return slug;
    }

    public void setSlug(String slug) {
        if (slug != null && !slug.trim().isEmpty()) {
            this.slug = slug.trim();
        }
    }

    public String getName() {
        return name;
    }

    public void setName(String name) {
        this.name = (name == null || name.trim().isEmpty())
                ? "Untitled Recipe" : name.trim();
    }

    public String getDescription() {
        return description;
    }

    public void setDescription(String description) {
        this.description = description == null ? "" : description.trim();
    }

    public void addIngredient(String ingredient) {
        if (ingredient != null && !ingredient.trim().isEmpty()) {
            ingredients.add(ingredient.trim());
        }
    }

    public void addStep(String instruction) {
        if (instruction != null && !instruction.trim().isEmpty()) {
            steps.add(instruction.trim());
        }
    }

    public List<String> getIngredients() {
        return Collections.unmodifiableList(ingredients);
    }

    public List<String> getSteps() {
        return Collections.unmodifiableList(steps);
    }

    public void setIngredients(List<String> items) {
        ingredients.clear();
        if (items != null) {
            for (String item : items) {
                addIngredient(item);
            }
        }
    }

    public void setSteps(List<String> instructions) {
        steps.clear();
        if (instructions != null) {
            for (String instruction : instructions) {
                addStep(instruction);
            }
        }
    }

    @Override
    public String toString() {
        return name + " (" + slug + ")";
    }
}
