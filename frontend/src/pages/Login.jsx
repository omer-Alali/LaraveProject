import { useState } from "react";
import { apiPost } from "../api";
import { useNavigate } from "react-router-dom";

export default function Login() {
  const nav = useNavigate();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [msg, setMsg] = useState("");

  async function handleLogin(e) {
    e.preventDefault();

    const res = await apiPost("/login", { email, password });

    if (res.token) {
      localStorage.setItem("token", res.token);
      nav("/students");
    } else {
      setMsg("البيانات غير صحيحة");
    }
  }

  return (
    <div style={{ padding: 40 }}>
      <h2>تسجيل الدخول</h2>

      <form onSubmit={handleLogin}>
        <input
          type="email"
          placeholder="الايميل"
          value={email}
          onChange={(e) => setEmail(e.target.value)}
        /><br /><br />

        <input
          type="password"
          placeholder="كلمة السر"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
        /><br /><br />

        <button type="submit">تسجيل الدخول</button>
      </form>

      {msg && <p>{msg}</p>}
    </div>
  );
}