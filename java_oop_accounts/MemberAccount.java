/** Lesson 6 - INHERITANCE: a member is an Account that also has a password. */
public class MemberAccount extends Account {

    private final String passwordHash;
    private final String salt;

    // Lesson 4 - CONSTRUCTOR OVERLOADING + CHAINING (the shorter ones call the longest one)
    public MemberAccount(String name) {
        this(name, "");
    }

    public MemberAccount(String name, String email) {
        this(name, email, "", "");
    }

    public MemberAccount(String name, String email, String passwordHash, String salt) {
        this(name, email, passwordHash, salt, "member_" + PasswordHasher.randomHex(8));
    }

    public MemberAccount(String name, String email, String passwordHash, String salt, String id) {
        super(name, email, id);
        this.passwordHash = passwordHash;
        this.salt = salt;
    }

    // Lesson 2 - STATIC factory: builds a member from a plain password
    public static MemberAccount fromPassword(String name, String email, String plainPassword) {
        String salt = PasswordHasher.randomHex(16);
        return new MemberAccount(name, email, PasswordHasher.hash(plainPassword, salt), salt);
    }

    @Override public String getRole()               { return "Member"; }
    @Override public boolean canCreateProcedures()  { return true; }

    public boolean verifyPassword(String plainPassword) {
        return PasswordHasher.hash(plainPassword, salt).equals(passwordHash);
    }

    /** One line of the accounts file: id|name|email|salt|hash   (never the plain password) */
    public String toRecord() {
        return String.join("|", getId(), getName(), getEmail(), salt, passwordHash);
    }

    public static MemberAccount fromRecord(String line) {
        String[] p = line.split("\\|", -1);
        return new MemberAccount(p[1], p[2], p[4], p[3], p[0]);
    }
}
