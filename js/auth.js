/*
 * Sign up / Log in forms and the small "who is using the site" API used by the other scripts.
 * The real work is done by the classes in js/accounts.js (Account, GuestAccount,
 * MemberAccount, AccountManager). This is a front-end demo, not real security:
 * accounts live in this browser only (see the note at the top of accounts.js).
 */
(function () {
  const manager = window.mcqAccounts.manager;

  window.mcqAuth = {
    // Used by the forms below
    signup: (values) => manager.register(values),
    login: ({ email, password }) => manager.login(email, password),
    logout: () => manager.logout(),

    // The logged-in member, or null when the visitor is a guest
    currentUser() {
      const account = manager.currentAccount();
      return account.isGuest() ? null : { name: account.getName(), email: account.getEmail() };
    },

    // Who is acting right now (member OR guest) - sent along when sharing/liking a procedure
    identity() {
      const account = manager.currentAccount();
      return {
        id: account.getId(),
        name: account.getContributorName(),
        isGuest: account.isGuest(),
        role: account.getRole(),
      };
    },
  };

  // ----- Forms (only exist on login.php / signup.php) -----
  document.addEventListener("DOMContentLoaded", () => {
    function wire(form, handler) {
      if (!form) return;
      const errorBox = form.querySelector(".form-error");
      const button = form.querySelector(".auth-submit");

      form.addEventListener("submit", async (event) => {
        event.preventDefault();
        errorBox.hidden = true;
        const values = Object.fromEntries(new FormData(form).entries());
        button.disabled = true;
        try {
          await handler(values);
          window.location.href = "index.php";
        } catch (error) {
          errorBox.textContent = error.message;
          errorBox.hidden = false;
          button.disabled = false;
        }
      });
    }

    wire(document.getElementById("signupForm"), (v) => window.mcqAuth.signup(v));
    wire(document.getElementById("loginForm"), (v) => window.mcqAuth.login(v));
  });
})();
