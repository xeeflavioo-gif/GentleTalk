import React, { useState } from "react";
import ReactDOM from "react-dom/client";

const sampleStats = [
  { label: "Total Appointments", value: "12", detail: "↑ 20% from last week" },
  { label: "Completed", value: "8", detail: "↑ 10% from last week" },
  { label: "Upcoming", value: "3", detail: "View schedule" },
  { label: "Earnings (May)", value: "₱24,075", detail: "↑ 15% from Apr" },
];

const samplePatients = [
  { name: "John Dela Cruz", status: "Active", next: "May 28 • 10:00 AM" },
  { name: "Maria Garcia", status: "Active", next: "May 28 • 11:00 AM" },
  { name: "Kevin Reyes", status: "Pending", next: "May 30 • 02:00 PM" },
];

function Badge({ children, color }) {
  return (
    <span className={`inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ${color}`}>
      {children}
    </span>
  );
}

function App() {
  const [section, setSection] = useState("dashboard");

  return (
    <div className="min-h-screen bg-slate-50 text-slate-900">
      <div className="max-w-7xl mx-auto px-4 py-8">
        <header className="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <p className="text-sm font-medium text-blue-600">Psychiatrist Dashboard</p>
            <h1 className="mt-2 text-3xl font-bold tracking-tight text-slate-900">Welcome back, Dr. Santos</h1>
            <p className="mt-2 text-sm text-slate-500">Manage patients, appointments, and care activities from one place.</p>
          </div>
          <div className="flex flex-wrap gap-3">
            {['Dashboard','Patients','Appointments','Schedule'].map(item => (
              <button
                key={item}
                type="button"
                onClick={() => setSection(item.toLowerCase())}
                className={`rounded-full px-4 py-2 text-sm font-semibold transition ${section === item.toLowerCase() ? 'bg-blue-600 text-white' : 'bg-white text-slate-700 shadow-sm hover:bg-slate-100'}`}
              >
                {item}
              </button>
            ))}
          </div>
        </header>

        <main className="space-y-8">
          <section className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            {sampleStats.map(item => (
              <div key={item.label} className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p className="text-sm text-slate-500">{item.label}</p>
                <p className="mt-4 text-3xl font-semibold text-slate-900">{item.value}</p>
                <p className="mt-2 text-sm text-slate-500">{item.detail}</p>
              </div>
            ))}
          </section>

          <section className="grid gap-4 lg:grid-cols-3">
            <div className="lg:col-span-2 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
              <div className="flex items-center justify-between gap-4 mb-4">
                <div>
                  <h2 className="text-lg font-semibold text-slate-900">My Patients</h2>
                  <p className="text-sm text-slate-500">Active care plan and upcoming sessions.</p>
                </div>
                <button className="rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Add Patient</button>
              </div>
              <div className="space-y-4">
                {samplePatients.map(patient => (
                  <div key={patient.name} className="flex flex-col gap-4 rounded-3xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                      <p className="font-semibold text-slate-900">{patient.name}</p>
                      <p className="text-sm text-slate-500">Next appointment: {patient.next}</p>
                    </div>
                    <Badge color={patient.status === 'Active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}>{patient.status}</Badge>
                  </div>
                ))}
              </div>
            </div>

            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
              <h2 className="text-lg font-semibold text-slate-900 mb-3">Today's Focus</h2>
              <ul className="space-y-3 text-sm text-slate-600">
                <li>• Review new patient intake forms</li>
                <li>• Confirm telehealth sessions for the afternoon</li>
                <li>• Update progress notes for active treatment plans</li>
              </ul>
            </div>
          </section>
        </main>
      </div>
    </div>
  );
}

const root = ReactDOM.createRoot(document.getElementById("psychiatrist-app"));
root.render(<App />);
