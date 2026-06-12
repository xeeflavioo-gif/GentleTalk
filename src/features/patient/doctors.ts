// Static catalog of bookable providers. Stands in for a real directory API;
// the booking flow and dashboard recommendations read from here.
export interface Doctor {
  id: string;
  name: string;
  specialty: string;
  rating: number;
  reviews: number;
  experienceYears: number;
  initials: string;
}

export const DOCTORS: Doctor[] = [
  {
    id: "maria-santos",
    name: "Dr. Maria Santos",
    specialty: "Psychiatrist",
    rating: 4.9,
    reviews: 125,
    experienceYears: 8,
    initials: "MS",
  },
  {
    id: "kyle-ramos",
    name: "Dr. Kyle Ramos",
    specialty: "Psychologist",
    rating: 4.8,
    reviews: 98,
    experienceYears: 6,
    initials: "KR",
  },
  {
    id: "juan-dela-cruz",
    name: "Dr. Juan Dela Cruz",
    specialty: "Counselor",
    rating: 4.7,
    reviews: 73,
    experienceYears: 5,
    initials: "JD",
  },
  {
    id: "ana-reyes",
    name: "Dr. Ana Reyes",
    specialty: "Clinical Psychologist",
    rating: 4.9,
    reviews: 142,
    experienceYears: 10,
    initials: "AR",
  },
];

export function getDoctor(id: string | undefined): Doctor | undefined {
  return DOCTORS.find((d) => d.id === id);
}