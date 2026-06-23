import { check } from "k6";
import { SharedArray } from "k6/data";
import http from "k6/http";

const users = new SharedArray("seeded_users", function () {
    return JSON.parse(open("../stress-test/users.json"));
});

export const options = {
    scenarios: {
        cache_hammer: {
            executor: "constant-vus",
            vus: 100,
            duration: "30s",
        },
    },
};

export function setup() {
    const baseUrl = "http://localhost:8001/api";
    const user = users[0];

    const loginRes = http.post(
        `${baseUrl}/auth/login`,
        JSON.stringify({ email: user.email, password: user.password }),
        {
            headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
            },
        },
    );

    return { token: loginRes.json("data.access_token") };
}

export default function (data) {
    const baseUrl = "http://localhost:8001/api";

    const res = http.get(`${baseUrl}/products`, {
        headers: {
            Accept: "application/json",
            Authorization: `Bearer ${data.token}`,
        },
    });

    check(res, {
        "Fetched products successfully (200)": (r) => r.status === 200,
    });
}
