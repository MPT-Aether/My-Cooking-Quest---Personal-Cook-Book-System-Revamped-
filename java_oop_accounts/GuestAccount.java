/** Lesson 6 - INHERITANCE: a guest IS an Account. */
public class GuestAccount extends Account {

    public GuestAccount() {
        this(PasswordHasher.randomHex(8));      // Lesson 4: constructor chaining
    }

    public GuestAccount(String id) {
        super("Guest", "", id);                 // Lesson 4/6: call the parent constructor first
    }

    @Override public String getRole()             { return "Guest"; }
    @Override public boolean canCreateProcedures() { return true; }   // guests may share a procedure too
    @Override public String getDisplayName()      { return "Guest"; }

    // Lesson 9 - OVERRIDING: a guest is shown with a short code so guests can be told apart
    @Override public String getContributorName() {
        String id = getId();
        String tail = id == null || id.length() < 4 ? "0000" : id.substring(id.length() - 4).toUpperCase();
        return "Guest-" + tail;
    }
}
