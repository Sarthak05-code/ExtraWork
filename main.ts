interface Exort {
  id: number;
  name: string;
  email?: string;
}

function interfacePrinter(id: number, name: string, email?: string): void {
  if (email !== undefined) {
    console.log(`Your ID is ${id}, your name is ${name} and email is ${email}`);
  } else {
    console.log(`Your ID is ${id}, your name is ${name}`);
  }
}

const exort: Exort = {
  id: 101,
  name: "Sarthak",
};

const anotherexort: Exort = {
  id: 102,
  name: "Sagar",
  email: "ytsarthak1@gmail.com",
};

interfacePrinter(exort.id, exort.name);

interfacePrinter(anotherexort.id, anotherexort.name, anotherexort.email);

