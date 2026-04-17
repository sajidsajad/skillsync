## 🚀 SkillSync Stripe Implementation Gist

### 1. Account & Keys Setup (The Foundation)
* **Stripe Dashboard:** Pehle `stripe.com` par account banaya aur **Test Mode** on kiya.
* **API Keys:** Dashboard se do keys uthayi:
    * `Publishable Key (pk_test)` -> Frontend ke liye.
    * `Secret Key (sk_test)` -> Backend ke liye.
* **Environment Setup:** In keys ko `.env` file mein save kiya taaki code secure rahe.

### 2. Stripe CLI Installation (The Developer's Bridge)
* **CLI Download:** Stripe CLI install ki taaki hum local machine aur Stripe servers ko connect kar sakein.
* **Authentication:** `stripe login` chala kar terminal ko apne account se pair kiya.
* **Purpose:** Iska main kaam webhooks ko bina live server ke apne `localhost` par "Listen" karna hai.

### 3. Laravel Route & Security (The Entry Point)
* **Routes:** Do main routes banaye:
    * `/stripe/session`: Payment start karne ke liye (POST).
    * `/stripe/webhook`: Stripe ka signal receive karne ke liye (POST).
* **CSRF Protection:** Kyunki Webhook request Stripe se aati hai (hamare app se nahi), isliye `bootstrap/app.php` mein `/stripe/webhook` ko CSRF check se "Except" kiya.



### 4. Backend Logic (The Brain)
* **StripeController:** Isne Stripe API se "Checkout Session" banwaya aur **Metadata** mein `user_id` bheja. Response mein mile URL ko frontend par pass kiya.
* **WebhookController:** Isne Stripe se aane wale signal ko verify kiya. Jab `checkout.session.completed` event mila, toh metadata se ID nikaal kar database mein **Balance Update** kiya aur **Transaction Log** banaya.

### 5. Frontend Integration (The Trigger)
* **Vue.js Logic:** User se amount liya aur Axios ke zariye backend se Stripe URL mangwaya.
* **Redirection:** `window.location.href` use karke user ko Stripe ke secure payment page par redirect kiya.
* **UI Update:** Payment success ke baad user wapas Wallet page par aaya, jahan use updated balance aur red/green transactions dikhne lage.

### 6. Local Testing (The Final Polish)
* **Tunneling:** Terminal mein `stripe listen --forward-to localhost:8000/stripe/webhook` chala kar ek tunnel banayi.
* **Verification:** Test card (`4242...`) use karke payment ki aur terminal mein `200 OK` status check kiya.

---

### 🔥 Key Takeaways (Important Lessons)
* **Metadata is King:** Bina metadata ke webhook ko pata nahi chalega ki kis user ka paisa aaya hai.
* **Webhook vs Redirect:** Balance hamesha Webhook par update hota hai, Redirect URL par nahi (security ke liye).
* **Tenant Context:** Multi-tenant app mein har transaction ke saath `tenant_id` hona zaroori hai.

