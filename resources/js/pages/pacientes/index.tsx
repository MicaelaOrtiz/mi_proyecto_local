import { Link } from '@inertiajs/react';

export default function Index({ pacientes }) {
    return (
        <div>
            <h1>Pacientes</h1>

            <Link href="/pacientes/create">Crear paciente</Link>

            <ul>
                {pacientes.map((p) => (
                    <li key={p.id}>
                        {p.nombre} {p.apellido}

                        <Link href={`/pacientes/${p.id}/edit`}>Editar</Link>
                    </li>
                ))}
            </ul>
        </div>
    );
}