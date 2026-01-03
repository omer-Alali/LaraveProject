import { useNavigate } from "react-router-dom";

export default function DashboardLayout({ children }) {

  const navigate = useNavigate();

  const logout = () => {
    localStorage.removeItem("token");
    navigate("/login");
  };

  return (
    <div style={{ display: "flex", height: "100vh" }}>

      {/* Sidebar */}
      <aside style={{
        width: "250px",
        background: "#1e3a8a",
        color: "white",
        padding: "20px"
      }}>
        <h2>School System</h2>

        <nav style={{ marginTop: "20px" }}>
          <p onClick={() => navigate("/dashboard")} style={{ cursor:"pointer" }}>🏠 Dashboard</p>
          <p onClick={() => navigate("/students")} style={{ cursor:"pointer" }}>👨‍🎓 الطلاب</p>
          <p onClick={() => navigate("/classes")} style={{ cursor:"pointer" }}>🏫 الصفوف</p>
          <p onClick={() => navigate("/attendance")} style={{ cursor:"pointer" }}>📅 الحضور</p>
          <p onClick={() => navigate("/grades")} style={{ cursor:"pointer" }}>🧮 الدرجات</p>
        </nav>

        <button
          onClick={logout}
          style={{ marginTop: "30px", background:"red", color:"white" }}
        >
          تسجيل الخروج
        </button>
      </aside>

      {/* Main Content */}
      <main style={{ flex: 1, padding: "20px", background:"#f3f4f6" }}>
        {children}
      </main>
    </div>
  );
}