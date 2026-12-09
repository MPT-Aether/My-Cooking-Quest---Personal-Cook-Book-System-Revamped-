/**
 * Lesson 7 - ABSTRACT CLASS. It describes what every account has and must do,
 * but you cannot write "new Account()". Create a GuestAccount or a MemberAccount.
 */
public abstract class Account implements Identifiable {

    // Lesson 2 - STATIC field: one copy shared by every account object
    private static int totalCreated = 0;

    // Lesson 5 - ENCAPSULATION: fields are private, reached only through getters/setters
    private final String id;
    private String name;
    private final String email;

    // Lesson 4 - CONSTRUCTORS (overloaded) and constructor chaining with this(...)
    protected Account(String name) {
        this(name, "");
    }

    protected Account(String name, String email) {
        this(name, email, null);
    }

    protected Account(String name, String email, String id) {
        this.id = id;
        this.email = email == null ? "" : email.trim().toLowerCase();
        setName(name);
        totalCreated++;
    }

    // Lesson 2 - STATIC methods: no account object is needed to call them
    public static int getTotalCreated() {
        return totalCreated;
    }

    public static boolean isValidEmail(String email) {
        return email != null && email.trim().matches("^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$");
    }

    // Lesson 5 - getters (is... for a boolean) and a setter that validates
    @Override public String getId()   { return id; }
    public String getName()           { return name; }
    public String getEmail()          { return email; }
    public boolean isGuest()          { return getRole().equals("Guest"); }

    public void setName(String newName) {
        String cleaned = newName == null ? "" : newName.trim();
        if (cleaned.isEmpty()) throw new IllegalArgumentException("Please enter your full name.");
        if (cleaned.length() > 40) throw new IllegalArgumentException("A name can have at most 40 characters.");
        this.name = cleaned;
    }

    // Lesson 7 - ABSTRACT methods: every subclass MUST write its own version
    public abstract String getRole();
    public abstract boolean canCreateProcedures();

    // Lesson 9 - POLYMORPHISM: subclasses may override these
    @Override public String getDisplayName() { return name; }
    public String getContributorName()       { return name; }

    public String describe() {
        return getRole() + ": " + getDisplayName();
    }
}
