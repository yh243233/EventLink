import { Heading } from "@chakra-ui/react";
import { MetaFunction } from "@remix-run/node";

export const meta: MetaFunction = () => {
    return [{ title: "Dashboard｜基幹システム" }]
}

export const handle = {
    heading: "Dashboard"
}

export default function Index() {
    return (
        <Heading fontSize="xl">Welcome to Dashboard</Heading>
    );
}
