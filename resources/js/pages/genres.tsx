import { Head } from "@inertiajs/react";

interface Genre {
    id: number;
    name: string;
    description: string;
}

interface Props {
    genres: Genre[];
}

export default function Genres({ genres }: Props) {
    return (
        <>
            <Head title="Genres" />
            <div className="max-w-4xl mx-auto py-10 px-4">
                <h1 className="text-2xl font-bold mb-6">Daftar Genre</h1>

                <table className="w-full text-sm border-collapse">
                    <thead>
                        <tr className="border-b text-left text-gray-500">
                            <th className="pb-3 pr-4">#</th>
                            <th className="pb-3 pr-4">Nama</th>
                            <th className="pb-3">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {genres.map((genre) => (
                            <tr key={genre.id} className="border-b last:border-0">
                                <td className="py-3 pr-4 text-gray-400">{genre.id}</td>
                                <td className="py-3 pr-4 font-medium whitespace-nowrap">{genre.name}</td>
                                <td className="py-3 text-gray-500">{genre.description}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </>
    );
}