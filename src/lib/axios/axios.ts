import Axios from "axios";

const axios = Axios.create({
  baseURL: "/api",
  headers: {
    "X-Requested-With": "XMLHttpRequest",
    Accept: "application/json",
  },
  withCredentials: true,
  withXSRFToken: true,
});

axios.defaults.withXSRFToken = true;
axios.defaults.withCredentials = true;

export default axios;
