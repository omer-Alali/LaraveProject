import { useEffect, useState } from "react";
import { apiGet } from "../api";

export default function StudentsPage() {
  const [students, setStudents] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    apiGet("/students").then((data) => {
      setStudents(data);
      setLoading(false);
    });
  }, []);

  if (loading) return <p>جارِ التحميل...</p>;

  return (
    <div style={{ padding: 30 }}>
      <h2>الطلاب</h2>

      {students.length === 0 && <p>لا يوجد طلاب</p>}

      <ul>
        {students.map((s) => (
          <li key={s.id}>
            {s.name} — {s.class_room?.name ?? "بدون صف"}
          </li>
        ))}
      </ul>
    </div>
  );
}